<?php

namespace App\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File as FacadesFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

    public function createPackagesJson($packageDetails)
    {
        // dd($packageDetails);
        $sequenceNumber = 1;
        $packages = [];
        foreach ($packageDetails as $key => $packageObject) {
            $package = [
                "groupPackageCount" => 1,
                // "sequenceNumber" => '1',
                "sequenceNumber" => $sequenceNumber,
                // "subPackagingType" => "PACKAGE",
                // "physicalPackaging" => 'YOUR_PACKAGING',
                // "customerReferences" => [
                //     [
                //         "customerReferenceType" => "INVOICE_NUMBER",
                //         "value" => ""
                //     ],
                //     [
                //         "customerReferenceType" => "P_O_NUMBER",
                //         "value" => ""
                //     ],
                //     [
                //         "customerReferenceType" => "CUSTOMER_REFERENCE",
                //         "value" => ""
                //     ]
                // ],
                // "declaredValue" => [
                //     "amount" => floatval($packageObject->DeclaredValue) ?? 0.00,
                //     "currency" => $packageObject->DeclaredValueCurr ?? "USD"
                // ],
                "weight" => [
                    "units" => $packageObject->UOMWeight ?? "KG",
                    "value" => floatval($packageObject->ChgWeight)
                ],
                "dimensions" => [
                    "length" => floatval($packageObject->Length),
                    "width" => floatval($packageObject->Width),
                    "height" => floatval($packageObject->Height),
                    "units" => $packageObject->UOMDimensions ?? "CM"
                ],
                // "itemDescriptionForClearance" => $packageObject->PackageDescription,
                // "contentRecord" => [
                //     [
                //         "itemNumber" => "2876",
                //         "receivedQuantity" => 256,
                //         "description" => "Description",
                //         "partNumber" => "456"
                //     ]
                // ],
                // "itemDescription" => $packageObject->PackageDescription,
                // "trackingNumber" => $packageObject->PackageTrackingNo
            ];
            array_push($packages, (object)$package);

            // Increment the sequence number for the next package
            $sequenceNumber++;
        }

        return $packages;
    }

    public function commodityJson($packageDetails)
    {
        $commodities = [];

        foreach ($packageDetails as $packageDetail) {
            $commodity =
                [
                    "description" => $packageDetail->PackageDescription,
                    // "harmonizedCode" => "",
                    "countryOfManufacture" => "US",
                    "numberOfPieces" => "1",
                    "weight" => [
                        "value" => floatval($packageDetail->ChgWeight),
                        "units" => "KG"
                    ],
                    "quantity" => "1",
                    "quantityUnits" => "PCS",
                    "unitPrice" => [
                        "amount" => "1", # TODO : get unit price
                        "currency" => "USD"
                    ],
                    "customsValue" => [
                        "amount" => floatval($packageDetail->DeclaredValue),
                        "currency" => "USD"
                    ]
            ];
            array_push($commodities, $commodity);
        }

        return $commodities;
    }

    public function getShipper($shipmentData)
    {
        $shipper = [
            "address" => [
                "city" => ucwords($shipmentData->ShipFromCity),
                "stateOrProvinceCode" => $shipmentData->ShipFromProvinceCode,
                "postalCode" => $shipmentData->ShipFromPinCode,
                "countryCode" => $shipmentData->ShipFromCountryCode,
                "residential" => false,
                "streetLines" => [
                    ucwords($shipmentData->ShipFromAddressLine1),
                ]
            ],
            "contact" => [
                "personName" => ucwords(trim($shipmentData->ShipFromAttentionName)),
                "phoneExtension" => str_replace("+", "", $shipmentData->ShipFromContactPhoneNoCode),
                "phoneNumber" => $shipmentData->ShipFromContactPhoneNoCode . '' . $shipmentData->ShipFromContactPhoneNo, # 9018328595,
                "companyName" => $shipmentData->ShipFromCompanyName, # "FREIGHT IN TIME"
            ]
        ];

        if (isset($shipmentData->ShipFromAddressLine2)) {
            array_push($shipper['address']['streetLines'], $shipmentData->ShipFromAddressLine2);
        }

        if(!isset($shipper['address']['stateOrProvinceCode']) || empty($shipper['address']['stateOrProvinceCode'])) {
            unset($shipper['address']['stateOrProvinceCode']);
        }

        return $shipper;
    }

    public function getRecipient($shipmentData)
    {
        $recipient = [
            "address" => [
                "city" => ucwords($shipmentData->ShipToCity),
                "stateOrProvinceCode" => $shipmentData->ShipToProvinceCode,
                "postalCode" => $shipmentData->ShipToPinCode,
                "countryCode" => $shipmentData->ShipToCountryCode,
                "residential" => false,
                "streetLines" => [
                    ucwords($shipmentData->ShipToAddressLine1),
                ]
            ],
            "contact" => [
                "personName" => ucwords(trim($shipmentData->ShipToAttentionName)),
                "phoneExtension" => str_replace("+", "", $shipmentData->ShipToContactPhoneNoCode),
                "phoneNumber" => $shipmentData->ShipToContactPhoneNoCode . '' . $shipmentData->ShipToContactPhoneNo, # 9018328595,
                "companyName" => $shipmentData->ShipToCompanyName, # "FREIGHT IN TIME"
            ]
        ];

        if (isset($shipmentData->ShipToAddressLine2)) {
            array_push($recipient['address']['streetLines'], $shipmentData->ShipToAddressLine2);
        }

        if (!isset($recipient['address']['stateOrProvinceCode']) || empty($recipient['address']['stateOrProvinceCode'])) {
            unset($recipient['address']['stateOrProvinceCode']);
        }

        return [$recipient];
    }

    public function createShipmentJson($shipmentData, $packageDetails, $waybillNo = null)
    {
        // dd($shipmentData, $packageDetails);


        $serviceType = $shipmentData->ServiceLevel ?? "INTERNATIONAL_ECONOMY";

        // Check if any package has a weight greater than 68
        foreach ($packageDetails as $package) {
            $weight = floatval($package['ChgWeight']);
            if ($weight > 68) {
                $serviceType = "INTERNATIONAL_ECONOMY_FREIGHT";
                break;  // No need to continue checking once we find one package with weight > 68
            }
        }

        $shipment['requestedShipment']['serviceType'] = $serviceType;

        $shipment = [
            "requestedShipment" => [
                "shipper" => $this->getShipper($shipmentData),
                "recipients" => $this->getRecipient($shipmentData),
                "shipDatestamp" => Carbon::now()->format('Y-m-d'),
                "pickupType" => "DROPOFF_AT_FEDEX_LOCATION",
                "serviceType" => $serviceType,
                // "serviceType" => $shipmentData->ServiceLevel ?? "INTERNATIONAL_ECONOMY",//INTERNATIONAL_PRIORITY // "INTERNATIONAL_ECONOMY_FREIGHT"
                // "serviceType" => "INTERNATIONAL_ECONOMY_FREIGHT",//INTERNATIONAL_PRIORITY // "INTERNATIONAL_ECONOMY_FREIGHT"
                "packagingType" => ($shipmentData->DocumentType == "ExpSaverL") ? "FEDEX_ENVELOPE" : "YOUR_PACKAGING",
                "totalPackageCount" => intval($shipmentData->TotalPackages),
                "blockInsightVisibility" => false,
                 "expressFreightDetail" => [
                     "bookingConfirmationNumber" => "123456789",
                     "shippersLoadAndCount" => intval($shipmentData->TotalPackages),
                     // "packingListEnclosed": true
                    ],
                "shippingChargesPayment" => [
                    "paymentType" => "SENDER"
                ],
                "customsClearanceDetail" => [
                    "totalCustomsValue" => [
                        "amount" => floatval($shipmentData->TotalDeclaredValue),
                        "currency" => "USD"
                    ],
                    "documentContent" => "DOCUMENTS_ONLY",
                    "isDocumentOnly" => ($shipmentData->DocumentType == "ExpSaverL") ? true : false,
                    "dutiesPayment" => [
                        "paymentType" => "RECIPIENT",
                        // "payor" => [
                        //     "responsibleParty" => [
                        //         "accountNumber" => [
                        //             "value" => config('fedex.shipping_account')
                        //         ]
                        //     ]
                        // ]
                    ],
                    "commodities" => [
                        [
                            "description" => $shipmentData->GoodsDescription ?? 'Box',
                            // "harmonizedCode" => "",
                            "countryOfManufacture" => "KE",
                            // "numberOfPieces" => intval($shipmentData->TotalPackages),
                            "weight" => [
                                "value" => floatval($shipmentData->TotalChgWeight),
                                "units" => "KG"
                            ],
                            "quantity" => intval($shipmentData->TotalPackages),
                            "quantityUnits" => "PCS",
                            "unitPrice" => [
                                "amount" => 0, # TODO : get unit price
                                "currency" => "USD"
                            ],
                            "customsValue" => [
                                "amount" => floatval($shipmentData->TotalDeclaredValue),
                                "currency" => "USD"
                            ]
                        ]
                    ]
                ],
                "labelSpecification" => [
                    "imageType" => "PDF",
                    "labelStockType" => "PAPER_85X11_TOP_HALF_LABEL",# PAPER_4X6 STOCK_4X6
                    "labelPrintingOrientation" => "TOP_EDGE_OF_TEXT_FIRST"
                ],
                "requestedPackageLineItems" => $this->createPackagesJson($packageDetails)
            ],
            "accountNumber" => [
                "value" => config('fedex.shipping_account')
            ],
            "labelResponseOptions" => "LABEL",
            "processingOptionType" => "SYNCHRONOUS_ONLY",# ALLOW_ASYNCHRONOUS
            // "oneLabelAtATime" => true
        ];

        // dd($shipmentData, $packageDetails, json_encode($shipment));
        return $shipment;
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
        // dd($response->object());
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

    public function processShipmentFedex($shipment, $packageDetails, $waybillNo = null)
    {
        $shipment_data = $this->createShipmentJson($shipment, $packageDetails, $waybillNo);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->generateToken()[1],
        ])->post(
            config('fedex.shipping_url'),
            $shipment_data
        );

        if (!isset($response->object()->errors[0]->code)) {

            foreach($packageDetails as $key => $package){

                $master_tracking_no = $response->object()->output->transactionShipments[0]->masterTrackingNumber;
                $pkg_tracking_no = $response->object()->output->transactionShipments[0]->pieceResponses[$key]->trackingNumber;
                $label_string = $response->object()->output->transactionShipments[0]->pieceResponses[$key]->packageDocuments[0]->encodedLabel;

                $document_name = $pkg_tracking_no . '-Fedex-AWB.pdf';
                $local_path = storage_path() . '/labels/' . $document_name;

                file_put_contents($local_path, base64_decode($label_string));

                $remoteFilePath = 'KE-UPS/AWB/' . $document_name;

                try {
                    Storage::disk('azure')->put($remoteFilePath, file_get_contents($local_path));
                } catch (Exception $ex) {
                    Log::warning($ex->getMessage());
                    return [false, $ex->getMessage(), null];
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

                if($key == 0){
                    // save the shipment response and no
                    FIT_ExpressShipmentInfo::where('Id', $shipment->Id)->update([
                        'UPSTrackingNo' => $master_tracking_no,
                        'ShipmentStatus' => 'Submitted',
                        'ProcessingStatus' => 'Processed',
                        'UPSSubmitDate' => \Carbon\Carbon::now(),
                        'ShipmentDataSent' => json_encode($shipment_data),
                        'ZPLFileString' => $call_response,
                    ]);
                }

                // update packages
                DB::table('FIT_ExpressProductDetails')->where('ExpressShipmentInfoID', $shipment->Id)->update([
                    'AWBFilePath' => 'KE-UPS/AWB/' . $document_name,
                    'PackageTrackingNo' => $pkg_tracking_no,
                    'AWBFileName' => $document_name
                ]);

                FacadesFile::delete($local_path);
            }


            return [true, 'Shipment Created !!', $pkg_tracking_no];
        }
        $msg = isset($response->object()->errors[0]->code) ? ($response->object()->errors[0]->code) : 'Shipment Not Created';
        return [false, $msg, null];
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
