<?php

namespace App\Models;

use Exception;
use Faker\Core\Number;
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

    public function createPackagesJson($packageDetails)
    {
        $packages = [];
        foreach ($packageDetails as $key => $packageObject) {
            $package = [
                "sequenceNumber" => ++$key,
                "subPackagingType" => "PACKAGE",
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
                "declaredValue" => [
                    "amount" => floatval($packageObject->DeclaredValue) ?? 0.00,
                    "currency" => $packageObject->DeclaredValueCurr ?? "USD"
                ],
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
                "itemDescriptionForClearance" => $packageObject->PackageDescription,
                // "contentRecord" => [
                //     [
                //         "itemNumber" => "2876",
                //         "receivedQuantity" => 256,
                //         "description" => "Description",
                //         "partNumber" => "456"
                //     ]
                // ],
                "itemDescription" => $packageObject->PackageDescription,
                "trackingNumber" => $packageObject->PackageTrackingNo
            ];
            array_push($packages, $package);
        }

        return $packages;
    }

    public function commodityJson($packageDetails)
    {
        $commodities = [];

        foreach ($packageDetails as $packageDetail) {
            $commodity = [
                [
                    "description" => $packageDetail->PackageDescription, # "videoCamera",
                    "harmonizedCode" => "",
                    "countryOfManufacture" => "US",
                    "numberOfPieces" => 1,
                    "weight" => [
                        "value" => floatval($packageDetail->ChgWeight),
                        "units" => "KG", # "LB"
                    ],
                    "quantity" => "1", # "1",
                    "quantityUnits" => "PCS",
                    // "unitPrice" => [
                    //     "amount" => "100", # "100",
                    //     "currency" => "USD", # "USD"
                    // ],
                    "customsValue" => [
                        "amount" => floatval($packageDetail->DeclaredValue) ?? 0.00, # "100",
                        "currency" => "USD"
                    ]
                ]
            ];
            array_push($commodities, $commodity);
        }

        return $commodities;
    }

    public function createShipmentJson($shipmentData, $packageDetails, $waybillNo = null)
    {

        $from_address_line_2 = null;
        if ($shipmentData->ShipFromAddressLine2 != null) {
            $from_address_line_2 = $shipmentData->ShipFromAddressLine2;
        }
        $shipmentss = [
            "mergeLabelDocOption" => "LABELS_ONLY",
            "requestedShipment" => [
                "shipDatestamp" => Carbon::now()->format('Y-m-d'),
                "totalDeclaredValue" => [
                    "amount" => floatval($shipmentData->TotalDeclaredValue),
                    "currency" => $shipmentData->TotalDeclaredValueCurr
                ],
                "shipper" => [
                    "address" => [
                        "streetLines" => [
                            ucwords($shipmentData->ShipFromAddressLine1), #"ELDAMA PEPONI ROAD",
                            $from_address_line_2 #"WESTLANDS KENYA"
                        ],
                        "city" => ucwords($shipmentData->ShipFromCity), # "MEMPHIS",
                        "stateOrProvinceCode" => $shipmentData->ShipFromProvinceCode ?? "KE-30", #"TN",
                        "postalCode" => $shipmentData->ShipFromPinCode, # "38116",
                        "countryCode" =>  $shipmentData->ShipFromCountryCode, # "US",
                        "residential" => true
                    ],
                    "contact" => [
                        "personName" => trim($shipmentData->ShipFromAttentionName), #"SALES ADMIN",
                        "emailAddress" => $shipmentData->ShipFromContractEmailID,
                        "phoneExtension" => str_replace("+", "", $shipmentData->ShipFromContactPhoneNoCode),
                        "phoneNumber" => $shipmentData->ShipFromContactPhoneNoCode . '' . $shipmentData->ShipFromContactPhoneNo, # 9018328595,
                        "companyName" => $shipmentData->ShipFromCompanyName, # "FREIGHT IN TIME"
                    ]
                ],
                "recipients" => [
                    [
                        "address" => [
                            "streetLines" => [
                                $shipmentData->ShipToAddressLine1, # "MAKENA LANE 56",
                                $shipmentData->ShipToAddressLine2 ?? null, # "RECIPIENTADDRESSLINE2",
                                # "RECIPIENTADDRESSLINE3"
                            ],
                            "city" => $shipmentData->ShipToCity, # "RECIPIENTCITY",
                            "stateOrProvinceCode" => $shipmentData->ShipToProvinceCode ?? "MH", # "",
                            "postalCode" => $shipmentData->ShipToPinCode, # "1000",
                            "countryCode" => $shipmentData->ShipToCountryCode, # "BE",
                            "residential" => false
                        ],
                        "contact" => [
                            "personName" => $shipmentData->ShipToAttentionName, # "MAKENA INDUSTRIES",
                            "emailAddress" => $shipmentData->ShipToContractEmailID,
                            "phoneExtension" => str_replace("+", "", $shipmentData->ShipToContactPhoneNoCode) ?? "",
                            "phoneNumber" => $shipmentData->ShipToContactPhoneNoCode . '' . $shipmentData->ShipToContactPhoneNo, # "9018328595"
                            "companyName" => $shipmentData->ShipToCompanyName
                        ],
                        "deliveryInstructions" => "Contact on delivery"
                    ]
                ],
                "pickupType" => "DROPOFF_AT_FEDEX_LOCATION", # "CONTACT_FEDEX_TO_SCHEDULE" "DROPOFF_AT_FEDEX_LOCATION" "USE_SCHEDULED_PICKUP"
                "serviceType" => "FEDEX_INTERNATIONAL_PRIORITY", # FEDEX_INTERNATIONAL_PRIORITY_EXPRESS, FEDEX_INTERNATIONAL_PRIORITY, FEDEX_REGIONAL_ECONOMY, FEDEX_REGIONAL_ECONOMY_FREIGHT
                "packagingType" => "YOUR_PACKAGING",
                "totalWeight" => floatval(number_format($shipmentData->TotalChgWeight, 1)),
                "shippingChargesPayment" => [
                    "paymentType" => "SENDER"
                ],
                "emailNotificationDetail" => [
                    "aggregationType" => "PER_SHIPMENT",
                    "emailNotificationRecipients" => [
                        [
                            "name" => "Fit Express Shipment Notification",
                            "emailNotificationRecipientType" => "OTHER",
                            "emailAddress" => "it3@freight-in-time.com",
                            "notificationFormatType" => "HTML",
                            "notificationType" => "EMAIL",
                            "locale" => "en_US",
                            "notificationEventType" => [
                                "ON_DELIVERY",
                                "ON_EXCEPTION",
                                "ON_SHIPMENT"
                            ]
                        ]
                    ],
                    "personalMessage" => "This is Fedex Shipment Notification intended for Showing shipment delivery exception and on shipment information."
                ],
                "customsClearanceDetail" => [
                    "totalCustomsValue" => [
                        "amount" => 1,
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
                    "commodities" => $this->commodityJson($packageDetails)
                ],
                "blockInsightVisibility" => false,
                "labelSpecification" => [
                    "labelFormatType" => "COMMON2D ",
                    "labelOrder" => "SHIPPING_LABEL_FIRST",
                    "printedLabelOrigin" => [
                        "address" => [
                            "streetLines" => [
                                $shipmentData->ShipFromAddressLine1, #"ELDAMA PEPONI ROAD",
                                $from_address_line_2 #"WESTLANDS KENYA"
                            ],
                            "city" => $shipmentData->ShipFromCity, # "MEMPHIS",
                            // "stateOrProvinceCode" => $shipmentData->ShipFromCountryCode, #"TN",
                            "postalCode" => $shipmentData->ShipFromPinCode, # "38116",
                            "countryCode" =>  $shipmentData->ShipFromCountryCode, # "US",
                            "residential" => false
                        ],
                        "contact" => [
                            "personName" => trim($shipmentData->ShipFromAttentionName), #"SALES ADMIN",
                            "emailAddress" => $shipmentData->ShipFromContractEmailID,
                            "phoneExtension" => str_replace("+", "", $shipmentData->ShipFromContactPhoneNoCode),
                            "phoneNumber" => $shipmentData->ShipFromContactPhoneNoCode . '' . $shipmentData->ShipFromContactPhoneNo, # 9018328595,
                            "companyName" => $shipmentData->ShipFromCompanyName, # "FREIGHT IN TIME"
                            // "faxNumber" => ""
                        ]
                    ],
                    "labelStockType" => "PAPER_4X6", # "PAPER_4X6" "PAPER_4X675" "PAPER_4X8" "PAPER_4X9" "PAPER_7X475" "PAPER_85X11_BOTTOM_HALF_LABEL" "PAPER_85X11_TOP_HALF_LABEL" "PAPER_LETTER" "STOCK_4X675_LEADING_DOC_TAB" "STOCK_4X8" "STOCK_4X9_LEADING_DOC_TAB" "STOCK_4X6" "STOCK_4X675_TRAILING_DOC_TAB" "STOCK_4X9_TRAILING_DOC_TAB" "STOCK_4X9" "STOCK_4X85_TRAILING_DOC_TAB" "STOCK_4X105_TRAILING_DOC_TAB"
                    "labelRotation" => "NONE", # "LEFT" "RIGHT" "UPSIDE_DOWN" "NONE"
                    "imageType" => "PDF", # "ZPLII" "EPL2" "PDF" "PNG"
                    "labelPrintingOrientation" => "TOP_EDGE_OF_TEXT_FIRST",
                    "returnedDispositionDetail" => true # email sent with label if true
                ],
                "totalPackageCount" => intval($shipmentData->TotalPackages) ?? 1,
                "requestedPackageLineItems" => $this->createPackagesJson($packageDetails),
            ],

            "labelResponseOptions" => "LABEL",
            "accountNumber" => [
                "value" => config('fedex.shipping_account')
            ],
            "shipAction" => "CONFIRM",
            "processingOptionType" => "ALLOW_ASYNCHRONOUS",
            "oneLabelAtATime" => true
        ];

        $shipment = [
            "mergeLabelDocOption" => "LABELS_ONLY",
            "requestedShipment" => [
                "shipDatestamp" => Carbon::now()->format('Y-m-d'),
                "pickupType" => "DROPOFF_AT_FEDEX_LOCATION",
                "serviceType" => "PRIORITY_OVERNIGHT",
                "packagingType" => "YOUR_PACKAGING",
                "totalWeight" => 20,
                "shipper" => [
                    "address" => [
                        "streetLines" => [
                            "10 FedEx Parkway",
                            "Suite 302"
                        ],
                        "city" => "Beverly Hills",
                        "stateOrProvinceCode" => "CA",
                        "postalCode" => "90210",
                        "countryCode" => "US",
                        "residential" => false
                    ],
                    "contact" => [
                        "personName" => "John Taylor",
                        "emailAddress" => "sample@company.com",
                        "phoneExtension" => "91",
                        "phoneNumber" => "1234567890",
                        "companyName" => "Fedex"
                    ],
                ],
                "recipients" => [
                    [
                        "address" => [
                            "streetLines" => [
                                "10 FedEx Parkway",
                                "Suite 302"
                            ],
                            "city" => "Beverly Hills",
                            "stateOrProvinceCode" => "CA",
                            "postalCode" => "90210",
                            "countryCode" => "US",
                            "residential" => false
                        ],
                        "contact" => [
                            "personName" => "John Taylor",
                            "emailAddress" => "sample@company.com",
                            "phoneExtension" => "91",
                            "phoneNumber" => "1234567890",
                            "companyName" => "FedEx"
                        ],
                        "deliveryInstructions" => "Delivery Instructions"
                    ]
                ],
                // "origin" => [
                //     "address" => [
                //         "streetLines" => [
                //             "10 FedEx Parkway",
                //             "Suite 302"
                //         ],
                //         "city" => "Beverly Hills",
                //         "stateOrProvinceCode" => "CA",
                //         "postalCode" => "38127",
                //         "countryCode" => "US",
                //         "residential" => false
                //     ],
                //     "contact" => [
                //         "personName" => "person name",
                //         "emailAddress" => "email address",
                //         "phoneNumber" => "phone number",
                //         "phoneExtension" => "phone extension",
                //         "companyName" => "company name",
                //         "faxNumber" => "fax number"
                //     ]
                // ],
                "shippingChargesPayment" => [
                    "paymentType" => "SENDER",
                ],
                // "customsClearanceDetail" => [
                //     "regulatoryControls" => "NOT_IN_FREE_CIRCULATION",
                //     "brokers" => [
                //         [
                //             "broker" => [
                //                 "address" => [
                //                     "streetLines" => [
                //                         "10 FedEx Parkway",
                //                         "Suite 302"
                //                     ],
                //                     "city" => "Beverly Hills",
                //                     "stateOrProvinceCode" => "CA",
                //                     "postalCode" => "90210",
                //                     "countryCode" => "US",
                //                     "residential" => false
                //                 ],
                //                 "contact" => [
                //                     "personName" => "John Taylor",
                //                     "emailAddress" => "sample@company.com",
                //                     "phoneNumber" => "1234567890",
                //                     "phoneExtension" => 91,
                //                     "companyName" => "Fedex",
                //                     "faxNumber" => 1234567
                //                 ],
                //                 "accountNumber" => [
                //                     "value" => config('fedex.shipping_account')
                //                 ],
                //                 "tins" => [
                //                     [
                //                         "number" => "number",
                //                         "tinType" => "FEDERAL",
                //                         "usage" => "usage",
                //                         "effectiveDate" => "2000-01-23T04:56:07.000+00:00",
                //                         "expirationDate" => "2000-01-23T04:56:07.000+00:00"
                //                     ]
                //                 ],
                //                 "deliveryInstructions" => "deliveryInstructions"
                //             ],
                //             "type" => "IMPORT"
                //         ]
                //     ],
                //     "commercialInvoice" => [
                //         "originatorName" => "originator Name",
                //         "comments" => [
                //             "optional comments for the commercial invoice"
                //         ],
                //         "customerReferences" => [
                //             [
                //                 "customerReferenceType" => "INVOICE_NUMBER",
                //                 "value" => "3686"
                //             ]
                //         ],
                //         "taxesOrMiscellaneousCharge" => [
                //             "amount" => 12.45,
                //             "currency" => "USD"
                //         ],
                //         "taxesOrMiscellaneousChargeType" => "COMMISSIONS",
                //         "freightCharge" => [
                //             "amount" => 12.45,
                //             "currency" => "USD"
                //         ],
                //         "packingCosts" => [
                //             "amount" => 12.45,
                //             "currency" => "USD"
                //         ],
                //         "handlingCosts" => [
                //             "amount" => 12.45,
                //             "currency" => "USD"
                //         ],
                //         "declarationStatement" => "declarationStatement",
                //         "termsOfSale" => "FCA",
                //         "specialInstructions" => "specialInstructions",
                //         "shipmentPurpose" => "REPAIR_AND_RETURN",
                //         "emailNotificationDetail" => [
                //             "emailAddress" => "neena@fedex.com",
                //             "type" => "EMAILED",
                //             "recipientType" => "SHIPPER"
                //         ]
                //     ],
                //     "freightOnValue" => "OWN_RISK",
                //     "dutiesPayment" => [
                //         "payor" => [
                //             "responsibleParty" => [
                //                 "address" => [
                //                     "streetLines" => [
                //                         "10 FedEx Parkway",
                //                         "Suite 302"
                //                     ],
                //                     "city" => "Beverly Hills",
                //                     "stateOrProvinceCode" => "CA",
                //                     "postalCode" => "38127",
                //                     "countryCode" => "US",
                //                     "residential" => false
                //                 ],
                //                 "contact" => [
                //                     "personName" => "John Taylor",
                //                     "emailAddress" => "sample@company.com",
                //                     "phoneNumber" => "1234567890",
                //                     "phoneExtension" => "phone extension",
                //                     "companyName" => "Fedex",
                //                     "faxNumber" => "fax number"
                //                 ],
                //                 "accountNumber" => [
                //                     "value" => config('fedex.shipping_account')
                //                 ],
                //                 "tins" => [
                //                     [
                //                         "number" => "number",
                //                         "tinType" => "FEDERAL",
                //                         "usage" => "usage",
                //                         "effectiveDate" => "2000-01-23T04:56:07.000+00:00",
                //                         "expirationDate" => "2000-01-23T04:56:07.000+00:00"
                //                     ],
                //                     [
                //                         "number" => "number",
                //                         "tinType" => "FEDERAL",
                //                         "usage" => "usage",
                //                         "effectiveDate" => "2000-01-23T04:56:07.000+00:00",
                //                         "expirationDate" => "2000-01-23T04:56:07.000+00:00"
                //                     ]
                //                 ]
                //             ]
                //         ],
                //         "billingDetails" => [
                //             "billingCode" => "billingCode",
                //             "billingType" => "billingType",
                //             "aliasId" => "aliasId",
                //             "accountNickname" => "accountNickname",
                //             "accountNumber" => config('fedex.shipping_account'),
                //             "accountNumberCountryCode" => "US"
                //         ],
                //         "paymentType" => "SENDER"
                //     ],
                //     "commodities" => [
                //         [
                //             "unitPrice" => [
                //                 "amount" => 12.45,
                //                 "currency" => "USD"
                //             ],
                //             "additionalMeasures" => [
                //                 [
                //                     "quantity" => 12.45,
                //                     "units" => "KG"
                //                 ]
                //             ],
                //             "numberOfPieces" => 12,
                //             "quantity" => 125,
                //             "quantityUnits" => "Ea",
                //             "customsValue" => [
                //                 "amount" => "1556.25",
                //                 "currency" => "USD"
                //             ],
                //             "countryOfManufacture" => "US",
                //             "cIMarksAndNumbers" => "87123",
                //             "harmonizedCode" => "0613",
                //             "description" => "description",
                //             "name" => "non-threaded rivets",
                //             "weight" => [
                //                 "units" => "KG",
                //                 "value" => 68
                //             ],
                //             "exportLicenseNumber" => "26456",
                //             "exportLicenseExpirationDate" => "2023-05-08T12:51:52Z",
                //             "partNumber" => "167",
                //             "purpose" => "BUSINESS",
                //             "usmcaDetail" => [
                //                 "originCriterion" => "A"
                //             ]
                //         ]
                //     ],
                //     "isDocumentOnly" => true,
                //     "recipientCustomsId" => [
                //         "type" => "PASSPORT",
                //         "value" => "123"
                //     ],
                //     "customsOption" => [
                //         "description" => "Description",
                //         "type" => "COURTESY_RETURN_LABEL"
                //     ],
                //     "importerOfRecord" => [
                //         "address" => [
                //             "streetLines" => [
                //                 "10 FedEx Parkway",
                //                 "Suite 302"
                //             ],
                //             "city" => "Beverly Hills",
                //             "stateOrProvinceCode" => "CA",
                //             "postalCode" => "90210",
                //             "countryCode" => "US",
                //             "residential" => false
                //         ],
                //         "contact" => [
                //             "personName" => "John Taylor",
                //             "emailAddress" => "sample@company.com",
                //             "phoneExtension" => "000",
                //             "phoneNumber" => "XXXX345671",
                //             "companyName" => "Fedex"
                //         ],
                //         "accountNumber" => [
                //             "value" => config('fedex.shipping_account')
                //         ],
                //         "tins" => [
                //             [
                //                 "number" => "123567",
                //                 "tinType" => "FEDERAL",
                //                 "usage" => "usage",
                //                 "effectiveDate" => "2000-01-23T04:56:07.000+00:00",
                //                 "expirationDate" => "2000-01-23T04:56:07.000+00:00"
                //             ]
                //         ]
                //     ],
                //     "generatedDocumentLocale" => "en_US",
                //     "exportDetail" => [
                //         "destinationControlDetail" => [
                //             "endUser" => "dest country user",
                //             "statementTypes" => "DEPARTMENT_OF_COMMERCE",
                //             "destinationCountries" => [
                //                 "USA",
                //                 "India"
                //             ]
                //         ],
                //         "b13AFilingOption" => "NOT_REQUIRED",
                //         "exportComplianceStatement" => "12345678901234567",
                //         "permitNumber" => "12345"
                //     ],
                //     "totalCustomsValue" => [
                //         "amount" => 12.45,
                //         "currency" => "USD"
                //     ],
                //     "partiesToTransactionAreRelated" => true,
                //     "declarationStatementDetail" => [
                //         "usmcaLowValueStatementDetail" => [
                //             "countryOfOriginLowValueDocumentRequested" => true,
                //             "customsRole" => "EXPORTER"
                //         ]
                //     ],
                //     "insuranceCharge" => [
                //         "amount" => 12.45,
                //         "currency" => "USD"
                //     ]
                // ],
                // "smartPostInfoDetail" => [
                //     "ancillaryEndorsement" => "RETURN_SERVICE",
                //     "hubId" => "5015",
                //     "indicia" => "PRESORTED_STANDARD",
                //     "specialServices" => "USPS_DELIVERY_CONFIRMATION"
                // ],
                "blockInsightVisibility" => true,
                "labelSpecification" => [
                    "labelFormatType" => "COMMON2D",
                    "labelOrder" => "SHIPPING_LABEL_FIRST",
                    "customerSpecifiedDetail" => [
                        "maskedData" => [
                            "CUSTOMS_VALUE",
                            "TOTAL_WEIGHT"
                        ],
                        "regulatoryLabels" => [
                            [
                                "generationOptions" => "CONTENT_ON_SHIPPING_LABEL_ONLY",
                                "type" => "ALCOHOL_SHIPMENT_LABEL"
                            ]
                        ],
                        "additionalLabels" => [
                            [
                                "type" => "CONSIGNEE",
                                "count" => 1
                            ]
                        ],
                        "docTabContent" => [
                            "docTabContentType" => "BARCODED",
                            "zone001" => [
                                "docTabZoneSpecifications" => [
                                    [
                                        "zoneNumber" => 0,
                                        "header" => "string",
                                        "dataField" => "string",
                                        "literalValue" => "string",
                                        "justification" => "RIGHT"
                                    ]
                                ]
                            ],
                            "barcoded" => [
                                "symbology" => "UCC128",
                                "specification" => [
                                    "zoneNumber" => 0,
                                    "header" => "string",
                                    "dataField" => "string",
                                    "literalValue" => "string",
                                    "justification" => "RIGHT"
                                ]
                            ]
                        ]
                    ],
                    "printedLabelOrigin" => [
                        "address" => [
                            "streetLines" => [
                                "10 FedEx Parkway",
                                "Suite 302"
                            ],
                            "city" => "Beverly Hills",
                            "stateOrProvinceCode" => "CA",
                            "postalCode" => "38127",
                            "countryCode" => "US",
                            "residential" => false
                        ],
                        "contact" => [
                            "personName" => "person name",
                            "emailAddress" => "it3@freight-in-time.com",
                            "phoneNumber" => "1234567890",
                            "phoneExtension" => "0",
                            "companyName" => "company name",
                            // "faxNumber" => "fax number"
                        ]
                    ],
                    "labelStockType" => "PAPER_85X11_TOP_HALF_LABEL",
                    "labelRotation" => "UPSIDE_DOWN",
                    "imageType" => "PDF",
                    "labelPrintingOrientation" => "TOP_EDGE_OF_TEXT_FIRST",
                    "returnedDispositionDetail" => true
                ],
                // "shippingDocumentSpecification" => [
                //     "generalAgencyAgreementDetail" => [
                //         "documentFormat" => [
                //             "provideInstructions" => true,
                //             "optionsRequested" => [
                //                 "options" => [
                //                     "SUPPRESS_ADDITIONAL_LANGUAGES",
                //                     "SHIPPING_LABEL_LAST"
                //                 ]
                //             ],
                //             "stockType" => "PAPER_LETTER",
                //             "dispositions" => [
                //                 [
                //                     "eMailDetail" => [
                //                         "eMailRecipients" => [
                //                             [
                //                                 "emailAddress" => "email@fedex.com",
                //                                 "recipientType" => "THIRD_PARTY"
                //                             ]
                //                         ],
                //                         "locale" => "en_US",
                //                         "grouping" => "NONE"
                //                     ],
                //                     "dispositionType" => "CONFIRMED"
                //                 ]
                //             ],
                //             "locale" => "en_US",
                //             "docType" => "PDF"
                //         ]
                //     ],
                //     "returnInstructionsDetail" => [
                //         "customText" => "This is additional text printed on Return instr",
                //         "documentFormat" => [
                //             "provideInstructions" => true,
                //             "optionsRequested" => [
                //                 "options" => [
                //                     "SUPPRESS_ADDITIONAL_LANGUAGES",
                //                     "SHIPPING_LABEL_LAST"
                //                 ]
                //             ],
                //             "stockType" => "PAPER_LETTER",
                //             "dispositions" => [
                //                 [
                //                     "eMailDetail" => [
                //                         "eMailRecipients" => [
                //                             [
                //                                 "emailAddress" => "email@fedex.com",
                //                                 "recipientType" => "THIRD_PARTY"
                //                             ]
                //                         ],
                //                         "locale" => "en_US",
                //                         "grouping" => "NONE"
                //                     ],
                //                     "dispositionType" => "CONFIRMED"
                //                 ]
                //             ],
                //             "locale" => "en_US",
                //             "docType" => "PNG"
                //         ]
                //     ],
                //     "op900Detail" => [
                //         "customerImageUsages" => [
                //             [
                //                 "id" => "IMAGE_5",
                //                 "type" => "SIGNATURE",
                //                 "providedImageType" => "SIGNATURE"
                //             ]
                //         ],
                //         "signatureName" => "Signature Name",
                //         "documentFormat" => [
                //             "provideInstructions" => true,
                //             "optionsRequested" => [
                //                 "options" => [
                //                     "SUPPRESS_ADDITIONAL_LANGUAGES",
                //                     "SHIPPING_LABEL_LAST"
                //                 ]
                //             ],
                //             "stockType" => "PAPER_LETTER",
                //             "dispositions" => [
                //                 [
                //                     "eMailDetail" => [
                //                         "eMailRecipients" => [
                //                             [
                //                                 "emailAddress" => "email@fedex.com",
                //                                 "recipientType" => "THIRD_PARTY"
                //                             ]
                //                         ],
                //                         "locale" => "en_US",
                //                         "grouping" => "NONE"
                //                     ],
                //                     "dispositionType" => "CONFIRMED"
                //                 ]
                //             ],
                //             "locale" => "en_US",
                //             "docType" => "PDF"
                //         ]
                //     ],
                //     "usmcaCertificationOfOriginDetail" => [
                //         "customerImageUsages" => [
                //             [
                //                 "id" => "IMAGE_5",
                //                 "type" => "SIGNATURE",
                //                 "providedImageType" => "SIGNATURE"
                //             ]
                //         ],
                //         "documentFormat" => [
                //             "provideInstructions" => true,
                //             "optionsRequested" => [
                //                 "options" => [
                //                     "SUPPRESS_ADDITIONAL_LANGUAGES",
                //                     "SHIPPING_LABEL_LAST"
                //                 ]
                //             ],
                //             "stockType" => "PAPER_LETTER",
                //             "dispositions" => [
                //                 [
                //                     "eMailDetail" => [
                //                         "eMailRecipients" => [
                //                             [
                //                                 "emailAddress" => "email@fedex.com",
                //                                 "recipientType" => "THIRD_PARTY"
                //                             ]
                //                         ],
                //                         "locale" => "en_US",
                //                         "grouping" => "NONE"
                //                     ],
                //                     "dispositionType" => "CONFIRMED"
                //                 ]
                //             ],
                //             "locale" => "en_US",
                //             "docType" => "PDF"
                //         ],
                //         "certifierSpecification" => "EXPORTER",
                //         "importerSpecification" => "UNKNOWN",
                //         "producerSpecification" => "SAME_AS_EXPORTER",
                //         "producer" => [
                //             "address" => [
                //                 "streetLines" => [
                //                     "10 FedEx Parkway",
                //                     "Suite 302"
                //                 ],
                //                 "city" => "Beverly Hills",
                //                 "stateOrProvinceCode" => "CA",
                //                 "postalCode" => "90210",
                //                 "countryCode" => "US",
                //                 "residential" => false
                //             ],
                //             "contact" => [
                //                 "personName" => "John Taylor",
                //                 "emailAddress" => "sample@company.com",
                //                 "phoneExtension" => "000",
                //                 "phoneNumber" => "XXXX345671",
                //                 "companyName" => "Fedex"
                //             ],
                //             "accountNumber" => [
                //                 "value" => config('fedex.shipping_account')
                //             ],
                //             "tins" => [
                //                 [
                //                     "number" => "123567",
                //                     "tinType" => "FEDERAL",
                //                     "usage" => "usage",
                //                     "effectiveDate" => "2000-01-23T04:56:07.000+00:00",
                //                     "expirationDate" => "2000-01-23T04:56:07.000+00:00"
                //                 ]
                //             ]
                //         ],
                //         "blanketPeriod" => [
                //             "begins" => "22-01-2020",
                //             "ends" => "2-01-2020"
                //         ],
                //         "certifierJobTitle" => "Manager"
                //     ],
                //     "usmcaCommercialInvoiceCertificationOfOriginDetail" => [
                //         "customerImageUsages" => [
                //             [
                //                 "id" => "IMAGE_5",
                //                 "type" => "SIGNATURE",
                //                 "providedImageType" => "SIGNATURE"
                //             ]
                //         ],
                //         "documentFormat" => [
                //             "provideInstructions" => true,
                //             "optionsRequested" => [
                //                 "options" => [
                //                     "SUPPRESS_ADDITIONAL_LANGUAGES",
                //                     "SHIPPING_LABEL_LAST"
                //                 ]
                //             ],
                //             "stockType" => "PAPER_LETTER",
                //             "dispositions" => [
                //                 [
                //                     "eMailDetail" => [
                //                         "eMailRecipients" => [
                //                             [
                //                                 "emailAddress" => "email@fedex.com",
                //                                 "recipientType" => "THIRD_PARTY"
                //                             ]
                //                         ],
                //                         "locale" => "en_US",
                //                         "grouping" => "NONE"
                //                     ],
                //                     "dispositionType" => "CONFIRMED"
                //                 ]
                //             ],
                //             "locale" => "en_US",
                //             "docType" => "PDF"
                //         ],
                //         "certifierSpecification" => "EXPORTER",
                //         "importerSpecification" => "UNKNOWN",
                //         "producerSpecification" => "SAME_AS_EXPORTER",
                //         "producer" => [
                //             "address" => [
                //                 "streetLines" => [
                //                     "10 FedEx Parkway",
                //                     "Suite 302"
                //                 ],
                //                 "city" => "Beverly Hills",
                //                 "stateOrProvinceCode" => "CA",
                //                 "postalCode" => "90210",
                //                 "countryCode" => "US",
                //                 "residential" => false
                //             ],
                //             "contact" => [
                //                 "personName" => "John Taylor",
                //                 "emailAddress" => "sample@company.com",
                //                 "phoneExtension" => "000",
                //                 "phoneNumber" => "XXXX345671",
                //                 "companyName" => "Fedex"
                //             ],
                //             "accountNumber" => [
                //                 "value" => config('fedex.shipping_account')
                //             ],
                //             "tins" => [
                //                 [
                //                     "number" => "123567",
                //                     "tinType" => "FEDERAL",
                //                     "usage" => "usage",
                //                     "effectiveDate" => "2000-01-23T04:56:07.000+00:00",
                //                     "expirationDate" => "2000-01-23T04:56:07.000+00:00"
                //                 ]
                //             ]
                //         ],
                //         "certifierJobTitle" => "Manager"
                //     ],
                //     "shippingDocumentTypes" => [
                //         "RETURN_INSTRUCTIONS"
                //     ],
                //     "certificateOfOrigin" => [
                //         "customerImageUsages" => [
                //             [
                //                 "id" => "IMAGE_5",
                //                 "type" => "SIGNATURE",
                //                 "providedImageType" => "SIGNATURE"
                //             ]
                //         ],
                //         "documentFormat" => [
                //             "provideInstructions" => true,
                //             "optionsRequested" => [
                //                 "options" => [
                //                     "SUPPRESS_ADDITIONAL_LANGUAGES",
                //                     "SHIPPING_LABEL_LAST"
                //                 ]
                //             ],
                //             "stockType" => "PAPER_LETTER",
                //             "dispositions" => [
                //                 [
                //                     "eMailDetail" => [
                //                         "eMailRecipients" => [
                //                             [
                //                                 "emailAddress" => "email@fedex.com",
                //                                 "recipientType" => "THIRD_PARTY"
                //                             ]
                //                         ],
                //                         "locale" => "en_US",
                //                         "grouping" => "NONE"
                //                     ],
                //                     "dispositionType" => "CONFIRMED"
                //                 ]
                //             ],
                //             "locale" => "en_US",
                //             "docType" => "PDF"
                //         ]
                //     ],
                //     "commercialInvoiceDetail" => [
                //         "customerImageUsages" => [
                //             [
                //                 "id" => "IMAGE_5",
                //                 "type" => "SIGNATURE",
                //                 "providedImageType" => "SIGNATURE"
                //             ]
                //         ],
                //         "documentFormat" => [
                //             "provideInstructions" => true,
                //             "optionsRequested" => [
                //                 "options" => [
                //                     "SUPPRESS_ADDITIONAL_LANGUAGES",
                //                     "SHIPPING_LABEL_LAST"
                //                 ]
                //             ],
                //             "stockType" => "PAPER_LETTER",
                //             "dispositions" => [
                //                 [
                //                     "eMailDetail" => [
                //                         "eMailRecipients" => [
                //                             [
                //                                 "emailAddress" => "email@fedex.com",
                //                                 "recipientType" => "THIRD_PARTY"
                //                             ]
                //                         ],
                //                         "locale" => "en_US",
                //                         "grouping" => "NONE"
                //                     ],
                //                     "dispositionType" => "CONFIRMED"
                //                 ]
                //             ],
                //             "locale" => "en_US",
                //             "docType" => "PDF"
                //         ]
                //     ]
                // ],
                // "rateRequestType" => [
                //     "LIST",
                //     "PREFERRED"
                // ],
                // "preferredCurrency" => "USD",
                "requestedPackageLineItems" => [
                    [
                        "sequenceNumber" => "1",
                        "subPackagingType" => "BUCKET",
                        "customerReferences" => [
                            [
                                "customerReferenceType" => "INVOICE_NUMBER",
                                "value" => "3686"
                            ]
                        ],
                        "declaredValue" => [
                            "amount" => 12.45,
                            "currency" => "USD"
                        ],
                        "weight" => [
                            "units" => "KG",
                            "value" => 68
                        ],
                        "dimensions" => [
                            "length" => 100,
                            "width" => 50,
                            "height" => 30,
                            "units" => "IN"
                        ],
                        "groupPackageCount" => 1,
                        "itemDescriptionForClearance" => "description",
                        "contentRecord" => [
                            [
                                "itemNumber" => "2876",
                                "receivedQuantity" => 256,
                                "description" => "Description",
                                "partNumber" => "456"
                            ]
                        ],
                        "itemDescription" => "item description for the package",
                        // "variableHandlingChargeDetail" => [
                        //     "rateType" => "PREFERRED_CURRENCY",
                        //     "percentValue" => 12.45,
                        //     "rateLevelType" => "INDIVIDUAL_PACKAGE_RATE",
                        //     "fixedValue" => [
                        //         "amount" => 24.45,
                        //         "currency" => "USD"
                        //     ],
                        //     "rateElementBasis" => "NET_CHARGE_EXCLUDING_TAXES"
                        // ],
                        // "packageSpecialServices" => [
                        //     "specialServiceTypes" => [
                        //         "ALCOHOL",
                        //         "NON_STANDARD_CONTAINER"
                        //     ],
                        //     "signatureOptionType" => "ADULT",
                        //     "priorityAlertDetail" => [
                        //         "enhancementTypes" => [
                        //             "PRIORITY_ALERT_PLUS"
                        //         ],
                        //         "content" => [
                        //             "string"
                        //         ]
                        //     ],
                        //     "signatureOptionDetail" => [
                        //         "signatureReleaseNumber" => "23456"
                        //     ],
                        //     "alcoholDetail" => [
                        //         "alcoholRecipientType" => "LICENSEE",
                        //         "shipperAgreementType" => "Retailer"
                        //     ],
                        //     "dangerousGoodsDetail" => [
                        //         "cargoAircraftOnly" => false,
                        //         "accessibility" => "INACCESSIBLE",
                        //         "options" => [
                        //             "LIMITED_QUANTITIES_COMMODITIES",
                        //             "ORM_D"
                        //         ]
                        //     ],
                        //     "packageCODDetail" => [
                        //         "codCollectionAmount" => [
                        //             "amount" => 12.45,
                        //             "currency" => "USD"
                        //         ]
                        //     ],
                        //     "pieceCountVerificationBoxCount" => 0,
                        //     "batteryDetails" => [
                        //         [
                        //             "batteryPackingType" => "CONTAINED_IN_EQUIPMENT",
                        //             "batteryRegulatoryType" => "IATA_SECTION_II",
                        //             "batteryMaterialType" => "LITHIUM_METAL"
                        //         ]
                        //     ],
                        //     "dryIceWeight" => [
                        //         "units" => "KG",
                        //         "value" => 68
                        //     ]
                        // ],
                        "trackingNumber" => "756477399"
                    ]
                ]
            ],
            "accountNumber" => [
                "value" => config('fedex.shipping_account')
            ],
            "labelResponseOptions" => "LABEL",
            // "shipAction" => "CONFIRM",
            "processingOptionType" => "ALLOW_ASYNCHRONOUS",
            // "oneLabelAtATime" => true

        ];

        // dd($shipmentData, $packageDetails, $shipment);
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
                $response,
                $response->object(),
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

        // if (!$valid_shipment[0]) {
        //     return [false, $valid_shipment[1]];
        // }

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->generateToken()[1],
        ])->post(
            config('fedex.shipping_url'),
            $valid_shipment[4]
        );

        dd($valid_shipment, $response);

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
                dd($ex->getMessage());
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
