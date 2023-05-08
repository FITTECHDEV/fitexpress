<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use File;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File as FacadesFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Str;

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

    public function createShipmentJson($shipmentData, $packageDetails, $waybillNo = null)
    {

        $from_address_line_2 = null;
        if($shipmentData->ShipFromAddressLine2 != null){
            $from_address_line_2 = $shipmentData->ShipFromAddressLine2;
        }
        $shipment = [
            "requestedShipment" => [
                "shipper" => [
                    "address" => [
                        "city" => $shipmentData->ShipFromCity, # "MEMPHIS",
                        "stateOrProvinceCode" => $shipmentData->ShipFromCountryCode, #"TN",
                        "postalCode" => $shipmentData->ShipFromPinCode, # "38116",
                        "countryCode" =>  $shipmentData->ShipFromCountryCode, # "US",
                        "residential" => false,
                        "streetLines" => [
                            $shipmentData->ShipFromAddressLine1, #"ELDAMA PEPONI ROAD",
                            $from_address_line_2 #"WESTLANDS KENYA"
                        ]
                    ],
                    "contact" => [
                        "personName" => $shipmentData->ShipFromAttentionName, #"SALES ADMIN",
                        "phoneNumber" => $shipmentData->ShipFromContactPhoneNo , # 9018328595,
                        "companyName" => $shipmentData->ShipFromCompanyName, # "FREIGHT IN TIME"
                    ]
                ],
                "recipients" => [
                    [
                        "contact" => [
                            "personName" => $shipmentData->ShipToAttentionName, # "MAKENA INDUSTRIES",
                            "phoneNumber" => $shipmentData->ShipToContactPhoneNo, # "9018328595"
                        ],
                        "address" => [
                            "streetLines" => [
                                $shipmentData->ShipToAddressLine1, # "MAKENA LANE 56",
                                $shipmentData->ShipToAddressLine2 ?? null, # "RECIPIENTADDRESSLINE2",
                                # "RECIPIENTADDRESSLINE3"
                            ],
                            "city" => $shipmentData->ShipToCity,# "RECIPIENTCITY",
                            "stateOrProvinceCode" => $shipmentData->ShipToProvinceCode ?? null, # Data->"",
                            "postalCode" => $shipmentData->ShipToProvinceCode, # "1000",
                            "countryCode" => $shipmentData->ShipToCountryCode, # "BE",
                            "residential" => true
                        ]
                    ]
                ],
                "shipDatestamp" => Carbon::now()->format('Y-m-d'),
                "pickupType" => "DROPOFF_AT_FEDEX_LOCATION", # "CONTACT_FEDEX_TO_SCHEDULE" "DROPOFF_AT_FEDEX_LOCATION" "USE_SCHEDULED_PICKUP"
                "serviceType" => "INTERNATIONAL_PRIORITY", # FEDEX_INTERNATIONAL_PRIORITY_EXPRESS, FEDEX_INTERNATIONAL_PRIORITY, FEDEX_REGIONAL_ECONOMY, FEDEX_REGIONAL_ECONOMY_FREIGHT
                "packagingType" => "YOUR_PACKAGING",
                "blockInsightVisibility" => false,
                "shippingChargesPayment" => [
                    "paymentType" => "SENDER"
                ],
                "customsClearanceDetail" => [
                    "totalCustomsValue" => [
                        "amount" => "0",
                        "currency" => "USD"
                    ],
                    "documentContent" => "DOCUMENTS_ONLY",
                    "dutiesPayment" => [
                        "paymentType" => "SENDER", # "SENDER" "RECIPIENT" "THIRD_PARTY" "COLLECT"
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
                            "description" => $shipmentData->GoodsDescription, # "videoCamera",
                            "harmonizedCode" => "",
                            "countryOfManufacture" => "",
                            "numberOfPieces" => $shipmentData->TotalPackages, # "1",
                            "weight" => [
                                "value" => $shipmentData->TotalChgWeight, # "20",
                                "units" => "KG", # "LB"
                            ],
                            "quantity" => "", # "1",
                            "quantityUnits" => "", "PCS",
                            "unitPrice" => [
                                "amount" => "",# "100",
                                "currency" => "", # "USD"
                            ],
                            "customsValue" => [
                                "amount" => "0",# "100",
                                "currency" => "USD"
                            ]
                        ]
                    ]
                ],
                "labelSpecification" => [
                    "imageType" => "PDF", # "ZPLII" "EPL2" "PDF" "PNG"
                    "labelStockType" => "PAPER_7X475", # "PAPER_4X6" "PAPER_4X675" "PAPER_4X8" "PAPER_4X9" "PAPER_7X475" "PAPER_85X11_BOTTOM_HALF_LABEL" "PAPER_85X11_TOP_HALF_LABEL" "PAPER_LETTER" "STOCK_4X675_LEADING_DOC_TAB" "STOCK_4X8" "STOCK_4X9_LEADING_DOC_TAB" "STOCK_4X6" "STOCK_4X675_TRAILING_DOC_TAB" "STOCK_4X9_TRAILING_DOC_TAB" "STOCK_4X9" "STOCK_4X85_TRAILING_DOC_TAB" "STOCK_4X105_TRAILING_DOC_TAB"
                    "labelRotation" => "NONE",# "LEFT" "RIGHT" "UPSIDE_DOWN" "NONE"
                ],
                "requestedPackageLineItems" => [
                    [
                        "physicalPackaging" => "FEDEX_PAK",
                        "weight" => [
                            "units" => "LB",
                            "value" => $shipmentData->TotalChgWeight
                        ],
                        "dimensions"=> [
                            "length" => 100,
                            "width" => 50,
                            "height" => 30,
                            "units" => "CM"
                        ],
                        "declaredValue"=> [
                            "amount"=> 12.45,
                            "currency"=> "USD"
                        ],
                    ]
                ]
            ],
            "accountNumber" => [
                "value" => config('fedex.shipping_account')
            ],
            "labelResponseOptions" => "LABEL",
            "processingOptionType" => "ALLOW_ASYNCHRONOUS",
            "oneLabelAtATime" => true
        ];

        dd($shipmentData, $packageDetails, $shipment);
    }

    public function validateFedexShipment($shipment_data)
    {
        // dd($shipment_data);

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

    public function processShipmentFedex($shipment, $processShipmentFedex, $waybillNo = null)
    {
        $shipment_data = $this->createShipmentJson($shipment, $processShipmentFedex, $waybillNo);

        // dd($shipment_data);

        $valid_shipment = $this->validateFedexShipment($shipment_data);

        // dd($valid_shipment);

        if (!$valid_shipment[0]) {
            return [false, $valid_shipment[1]];
        }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->generateToken()[1],
        ])->post(
                config('fedex.shipping_url'),
                $valid_shipment[2]
            );

        // dd($shipment->Id);

        if (!isset($response->object()->errors[0]->code)) {

            $pkg_tracking_no = $response->object()->output->transactionShipments[0]->pieceResponses[0]->trackingNumber;
            $label_string = $response->object()->output->transactionShipments[0]->pieceResponses[0]->packageDocuments[0]->encodedLabel;

            $document_name = $pkg_tracking_no . '-Fedex-AWB.pdf';
            $local_path = storage_path() . '/labels/' . $document_name;

            file_put_contents($local_path, base64_decode($label_string));

            $remoteFilePath = 'KE-UPS/AWB/' . $document_name;

            try {

                Storage::disk('azure')->put($remoteFilePath, file_get_contents($local_path));

            } catch (Exception $ex) {
                Log::warning($ex->getMessage());
            }


            $this->processDocument([
                'shipmentID' => $shipment->Id,
                'pkgId' => $shipment->Id,
                'description' => 'FedexAWB',
                'documentName' => $document_name,
                'documentPath' => $remoteFilePath,
                'user' => Auth::user()->full_name,
            ]);

            $call_response = json_encode($response->json());

            // save the shipment response and no
            FIT_ExpressShipmentInfo::where('Id', $shipment->Id)->update([
                'UPSTrackingNo' => $pkg_tracking_no,
                'ShipmentStatus' => 'Submitted',
                'ProcessingStatus' => 'Processed',
                'UPSSubmitDate' => \Carbon\Carbon::now(),
                'ZPLFileString' => $call_response,
            ]);

            // dd($shipment, FIT_ExpressShipmentInfo::where('Id', $shipment->Id)->first());

            FacadesFile::delete($local_path);

            return [true, 'Shipment Created !!', $pkg_tracking_no];
        }

        return [false, 'Shipment NOT Created !!', null];


    }

    public function processDocument($data)
    {
        try {
            // create a new file record
            $expressDocument = new FIT_ExpressDocument();
            $expressDocument->Id = Str::uuid();
            $expressDocument->ExpressShipmentInfoID = $data['shipmentID'];
            $expressDocument->ExpressProductDetailsId = $data['pkgId'] ?? $data['shipmentID'];
            $expressDocument->DocumentType = $data['description'];
            $expressDocument->Name = $data['documentName'];
            $expressDocument->FilePath = $data['documentPath'];
            $expressDocument->CreatedBy = $data['user'];
            $expressDocument->LastModifiedBy = $data['user'];
            $expressDocument->CreatedOn = Carbon::now();
            $expressDocument->LastModifiedOn = Carbon::now();
            $expressDocument->save();

        } catch (Exception $th) {
            Log::warning($th->getMessage());
        }
    }






}
