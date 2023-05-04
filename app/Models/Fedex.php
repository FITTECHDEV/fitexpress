<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;

class Fedex extends Model
{
    use HasFactory;

    public function generateToken(): array
    {

        $response = Http::asForm()->post(config('fedex.token_url'), [
            "grant_type" => "client_credentials",
            "client_id" => config('fedex.client_id'),
            "client_secret" => config('fedex.client_secret'),
        ]);

        if ($response->successful()) {
            return [$response->ok(), $response->object()->access_token];
        } else {
            return [$response->ok(), $response->object()->errors[0]->code];
        }
    }

    public function createShipmentJson($shipmentData = null)
    {
        return [
            "requestedShipment" => [
                "shipper" => [
                    "address" => [
                        "city" => "MEMPHIS",
                        "stateOrProvinceCode" => "TN",
                        "postalCode" => "38116",
                        "countryCode" => "US",
                        "residential" => false,
                        "streetLines" => [
                            "ELDAMA PEPONI ROAD",
                            "WESTLANDS KENYA"
                        ]
                    ],
                    "contact" => [
                        "personName" => "SALES ADMIN",
                        "phoneNumber" => 9018328595,
                        "companyName" => "FREIGHT IN TIME"
                    ]
                ],
                "recipients" => [
                    [
                        "contact" => [
                            "personName" => "MAKENA INDUSTRIES",
                            "phoneNumber" => "9018328595"
                        ],
                        "address" => [
                            "streetLines" => [
                                "MAKENA LANE 56",
                                "RECIPIENTADDRESSLINE2",
                                "RECIPIENTADDRESSLINE3"
                            ],
                            "city" => "RECIPIENTCITY",
                            "stateOrProvinceCode" => "",
                            "postalCode" => "1000",
                            "countryCode" => "BE",
                            "residential" => true
                        ]
                    ]
                ],
                "shipDatestamp" => Carbon::now()->format('Y-m-d'),
                "pickupType" => "DROPOFF_AT_FEDEX_LOCATION",
                "serviceType" => "INTERNATIONAL_PRIORITY",
                "packagingType" => "YOUR_PACKAGING",
                "blockInsightVisibility" => false,
                "shippingChargesPayment" => [
                    "paymentType" => "SENDER"
                ],
                "customsClearanceDetail" => [
                    "totalCustomsValue" => [
                        "amount" => "100",
                        "currency" => "USD"
                    ],
                    "documentContent" => "DOCUMENTS_ONLY",
                    "dutiesPayment" => [
                        "paymentType" => "SENDER",
                        "payor" => [
                            "responsibleParty" => [
                                "accountNumber" => [
                                    "value" => config('fedex.shipping_account')
                                ]
                            ]
                        ]
                    ],
                    "commodities" => [
                        [
                            "description" => "videoCamera",
                            "harmonizedCode" => "900211101000",
                            "countryOfManufacture" => "US",
                            "numberOfPieces" => "1",
                            "weight" => [
                                "value" => "20",
                                "units" => "LB"
                            ],
                            "quantity" => "1",
                            "quantityUnits" => "PCS",
                            "unitPrice" => [
                                "amount" => "100",
                                "currency" => "USD"
                            ],
                            "customsValue" => [
                                "amount" => "100",
                                "currency" => "USD"
                            ]
                        ]
                    ]
                ],
                "labelSpecification" => [
                    "imageType" => "PDF",
                    "labelStockType" => "PAPER_7X475"
                ],
                "requestedPackageLineItems" => [
                    [
                        "physicalPackaging" => "FEDEX_PAK",
                        "weight" => [
                            "units" => "LB",
                            "value" => "20"
                        ]
                    ]
                ]
            ],
            "accountNumber" => [
                "value" => config('fedex.shipping_account')
            ],
            "labelResponseOptions" => "LABEL",
            "processingOptionType" => "ALLOW_ASYNCHRONOUS"
        ];


    }

    public function validateFedexShipment()
    {
        $shipment_data = $this->createShipmentJson();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->generateToken()[1],
        ])->post(
                config('fedex.validate_shipment_url'),
                $shipment_data
            );
        if ($response->successful()) {
            return [
                (count((array) $response->object()->output) > 0) ? false : true,
                (count((array) $response->object()->output) > 0) ? $response->object()->output->alerts[0]->code : 'VALID.SHIPMENT',
                $shipment_data
            ];
        } else {
            return [
                $response->ok(),
                $response->object()->errors[0]->code,
                $shipment_data
            ];
        }
    }

    public function processShipmentFedex()
    {
        $valid_shipment = $this->validateFedexShipment();

        if (!$valid_shipment[0]) {
            return [false, $valid_shipment[1]];
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->generateToken()[1],
        ])->post(
                config('fedex.shipping_url'),
                $valid_shipment[2]
            );


        if (!isset($response->object()->errors[0]->code)) {
            $pkg_tracking_no = $response->object()->output->transactionShipments[0]->pieceResponses[0]->trackingNumber;
            $label_string = $response->object()->output->transactionShipments[0]->pieceResponses[0]->packageDocuments[0]->encodedLabel;
            $local_path = storage_path() . '/labels/' . $pkg_tracking_no . '-Fedex-AWB.pdf';

            file_put_contents($local_path, base64_decode($label_string));
        }



        dd($response->body());

    }






}
