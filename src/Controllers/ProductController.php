<?php

declare(strict_types=1);

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Framework\Controller\AbstractController;
use App\Entities\Product;
use Doctrine\ORM\EntityManagerInterface;

class ProductController extends AbstractController
{
    private const DEFAULT_MINUTES_PER_TRUCK_PER_DAY = 15;
    private const BUIENRADAR_FEED_URL = "https://data.buienradar.nl/2.0/feed/json";
    private const SNEEK_LAT = 53.03297;
    private const SNEEK_LON = 5.65890;

    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function index(ServerRequestInterface $request): ResponseInterface
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $repo = $this->em->getRepository(Product::class);
        $products = $repo->findAll();
        $query = $request->getQueryParams();
        $weather = $this->fetchBuienradarTemperature();
        $mode = $_SESSION["planning_mode"] ?? "auto";

        if (isset($query["reset_auto"]) && $query["reset_auto"] === "1") {
            $mode = "auto";
            $_SESSION["planning_mode"] = "auto";
            unset($_SESSION["manual_temperature"]);
        }

        if (isset($query["planning_mode"]) && in_array($query["planning_mode"], ["auto", "manual"], true)) {
            $mode = $query["planning_mode"];
            $_SESSION["planning_mode"] = $mode;
        }

        $minutesPerTruck = self::DEFAULT_MINUTES_PER_TRUCK_PER_DAY;
        if (isset($_SESSION["minutes_per_truck"]) && is_numeric($_SESSION["minutes_per_truck"])) {
            $minutesPerTruck = max(1, (int) $_SESSION["minutes_per_truck"]);
        }
        if (isset($query["minutes_per_truck"]) && $query["minutes_per_truck"] !== "" && is_numeric($query["minutes_per_truck"])) {
            $minutesPerTruck = max(1, (int) $query["minutes_per_truck"]);
            $_SESSION["minutes_per_truck"] = $minutesPerTruck;
        }

        if ($mode === "manual" && isset($query["temperature"]) && $query["temperature"] !== "" && is_numeric($query["temperature"])) {
            $_SESSION["manual_temperature"] = (float) $query["temperature"];
        }

        $manualTemperature = isset($_SESSION["manual_temperature"]) && is_numeric($_SESSION["manual_temperature"])
            ? (float) $_SESSION["manual_temperature"]
            : null;

        $temperature = $mode === "manual"
            ? $manualTemperature
            : $weather["temperature"];
        $temperatureSource = $mode === "manual" && $manualTemperature !== null
            ? "Handmatige invoer"
            : ($mode === "auto" ? ($weather["source"] ?? null) : null);

        $planning = [];
        $totalMinutes = 0;

        if ($temperature !== null) {
            foreach ($products as $product) {
                $frequency = $this->frequencyForTemperature($product, $temperature);
                $minutesToday = $product->getDurationMinutes() * $frequency;
                $totalMinutes += $minutesToday;

                $planning[] = [
                    "road" => $product,
                    "frequency" => $frequency,
                    "minutesToday" => $minutesToday,
                ];
            }
        }

        $trucksNeeded = $totalMinutes > 0
            ? (int) ceil($totalMinutes / $minutesPerTruck)
            : 0;

        return $this->render("product/index", [
            "products" => $products,
            "planningMode" => $mode,
            "manualTemperature" => $manualTemperature,
            "temperature" => $temperature,
            "temperatureSource" => $temperatureSource,
            "temperatureError" => $mode === "auto" ? $weather["error"] : null,
            "planning" => $planning,
            "totalMinutes" => $totalMinutes,
            "trucksNeeded" => $trucksNeeded,
            "minutesPerTruck" => $minutesPerTruck,
        ]);
    }

    public function show(ServerRequestInterface $request, array $args): ResponseInterface
    {
        $product = $this->em->find(Product::class, $args["id"]);

        return $this->render("product/show", [
            "product" => $product
        ]);
    }

    public function create(ServerRequestInterface $request): ResponseInterface
    {
        if ($request->getMethod() === "POST") {

            $parameters = $request->getParsedBody();

            $product = new Product;

            $product->setName($parameters["name"]);
            $product->setLocation($parameters["location"]);
            $product->setDurationMinutes((int) $parameters["duration_minutes"]);
            $product->setFrequencyBelowMinus4((int) $parameters["frequency_below_minus4"]);
            $product->setFrequencyMinus4ToMinus1((int) $parameters["frequency_minus4_to_minus1"]);
            $product->setFrequencyMinus1To1((int) $parameters["frequency_minus1_to_1"]);
            $product->setFrequencyAbove1((int) $parameters["frequency_above_1"]);

            $this->em->persist($product);

            $this->em->flush();

            return $this->redirect("/product/{$product->getId()}");
        }

        return $this->render("product/new");
    }

    public function delete(ServerRequestInterface $request, array $args): ResponseInterface
    {
        $product = $this->em->find(Product::class, $args["id"]);

        if ($product !== null) {
            $this->em->remove($product);
            $this->em->flush();
        }

        return $this->redirect("/products");
    }

    private function frequencyForTemperature(Product $road, float $temperature): int
    {
        if ($temperature < -4) {
            return $road->getFrequencyBelowMinus4();
        }

        if ($temperature < -1) {
            return $road->getFrequencyMinus4ToMinus1();
        }

        if ($temperature <= 1) {
            return $road->getFrequencyMinus1To1();
        }

        return $road->getFrequencyAbove1();
    }

    /**
     * @return array{temperature: ?float, source: ?string, error: ?string}
     */
    private function fetchBuienradarTemperature(): array
    {
        $context = stream_context_create([
            "http" => [
                "timeout" => 8,
            ],
            "ssl" => [
                "verify_peer" => true,
                "verify_peer_name" => true,
            ],
        ]);

        $json = @file_get_contents(self::BUIENRADAR_FEED_URL, false, $context);
        if ($json === false) {
            return [
                "temperature" => null,
                "source" => null,
                "error" => "Kon Buienradar niet ophalen. Gebruik handmatige temperatuur.",
            ];
        }

        $payload = json_decode($json, true);
        if (!is_array($payload)) {
            return [
                "temperature" => null,
                "source" => null,
                "error" => "Buienradar gaf ongeldige data terug.",
            ];
        }

        $stations = $payload["actual"]["stationmeasurements"] ?? null;
        if (!is_array($stations)) {
            return [
                "temperature" => null,
                "source" => null,
                "error" => "Temperatuurdata ontbreekt in Buienradar response.",
            ];
        }

        $selected = null;
        foreach ($stations as $station) {
            if (
                is_array($station)
                && isset($station["temperature"], $station["stationname"])
                && is_numeric($station["temperature"])
                && stripos((string) $station["stationname"], "Sneek") !== false
            ) {
                $selected = $station;
                break;
            }
        }

        if ($selected === null) {
            $nearest = null;
            $nearestDistance = null;

            foreach ($stations as $station) {
                if (
                    !is_array($station)
                    || !isset($station["temperature"], $station["stationname"])
                    || !is_numeric($station["temperature"])
                ) {
                    continue;
                }

                $lat = $this->extractCoordinate($station, ["lat", "latitude", "stationlat"]);
                $lon = $this->extractCoordinate($station, ["lon", "longitude", "stationlon"]);
                if ($lat === null || $lon === null) {
                    continue;
                }

                $distance = (($lat - self::SNEEK_LAT) ** 2) + (($lon - self::SNEEK_LON) ** 2);
                if ($nearestDistance === null || $distance < $nearestDistance) {
                    $nearest = $station;
                    $nearestDistance = $distance;
                }
            }

            if ($nearest !== null) {
                $selected = $nearest;
            }
        }

        if ($selected === null) {
            foreach ($stations as $station) {
                if (
                    is_array($station)
                    && isset($station["temperature"], $station["stationname"])
                    && is_numeric($station["temperature"])
                ) {
                    $selected = $station;
                    break;
                }
            }
        }

        if ($selected === null) {
            return [
                "temperature" => null,
                "source" => null,
                "error" => "Geen bruikbare stations met temperatuur gevonden.",
            ];
        }

        return [
            "temperature" => (float) $selected["temperature"],
            "source" => "Buienradar station: " . (string) $selected["stationname"],
            "error" => null,
        ];
    }

    private function extractCoordinate(array $station, array $keys): ?float
    {
        foreach ($keys as $key) {
            if (isset($station[$key]) && is_numeric($station[$key])) {
                return (float) $station[$key];
            }
        }

        return null;
    }
}
