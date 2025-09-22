/**
 * VARIABLE declaration
 */
let packages = [],
    package_summary = [];
let totalChargeableWeight = 0,
    totalVolumeWeight = 0,
    totalVolume = 0,
    totalPackageWeight = 0,
    totalDeclaredValue = 0,
    isInsured = 0,
    ServiceType = "Export",
    UserAccount = null;

// console.log(ServiceType);
/**Count the number of words and prevent further input */
function countChar(val, count, show = nul) {
    var len = val.value.length;
    if (len > count) {
        val.value = val.value.substring(0, count);
    } else {
        $("#" + show).text(count - len);
    }
}

function addPackage() {
    let packageStatus = validatePackge();

    if (packageStatus) {
        let identiclePackages = $("#packageQuantity").val();
        let package = {
            packageType: $("#packageType").val() || "", // Provide a default value (empty string) if NaN
            packageName: $.trim(
                $("#packageType option:selected").text().split(/\s/).join(" ")
            ),
            packageWeight: parseFloat(
                parseFloat($("#packageWeight").val()) || 0
            ).toFixed(2), // Provide a default value (0) if NaN
            packageLength: parseFloat(
                parseFloat($("#packageLength").val()) || 0
            ).toFixed(2), // Provide a default value (0) if NaN
            packageWidth: parseFloat(
                parseFloat($("#packageWidth").val()) || 0
            ).toFixed(2), // Provide a default value (0) if NaN
            packageHeight: parseFloat(
                parseFloat($("#packageHeight").val()) || 0
            ).toFixed(2), // Provide a default value (0) if NaN
            packageVolume: parseFloat(
                parseFloat($("#packageHeight").val()) *
                    parseFloat($("#packageWidth").val()) *
                    parseFloat($("#packageLength").val()) || 0
            ).toFixed(2), // Provide a default value (0) if NaN
            packageVolumeWeight:
                parseFloat(
                    parseFloat($("#packageHeight").val()) *
                        parseFloat($("#packageWidth").val()) *
                        parseFloat($("#packageLength").val()) || 0
                ).toFixed(2) / 5000, // Provide a default value (0) if NaN
            isInsured: $("#insuranceCheckBox").is(":checked") ? 1 : 0,
            barcodeIndicator: $("#barcodeIndicator").is(":checked") ? 1 : 0,
            declaredValueForCarriage: parseFloat(
                parseFloat($("#declaredValueForCarriage").val()) || 0
            ).toFixed(2), // Provide a default value (0) if NaN
            declaredValueForCarriageCurr: ServiceType.startsWith("Local")
                ? "KES"
                : "USD",
            referenceOne: $("#referenceOne").val() || "", // Provide a default value (empty string) if NaN
            referenceTwo: $("#referenceTwo").val() || "", // Provide a default value (empty string) if NaN
            volumetricWeight: parseFloat(
                parseFloat($("#volumetricWeight").val()) || 0
            ).toFixed(3), // Provide a default value (0) if NaN
            chargeableWeight: parseFloat(
                parseFloat($("#chargeableWeight").val()) || 0
            ).toFixed(3), // Provide a default value (0) if NaN
            hsCode: $("#hsCode").val() || "",
            serviceClass: $("#serviceClassToggle").val() || "",
        };
        // console.log(package);
        for (let index = 0; index < identiclePackages; index++) {
            packages.push(package);
        }
        createPackageUI(packages);
        clearPackageSummary();
        /*Calculate the package summary*/
        packageSummary();
        swal({
            title: "Success",
            text: "Package Added To Shipment.",
            icon: "success",
        });
    }
    return packageStatus;
}

/**
 *
 * @param pkg_array_id
 */
function updatePackage(pkg_array_id) {
    // console.log("updating");
    let validPackage = validatePackge();
    if (validPackage) {
        let package_id = $("#packageId").val() ?? "";
        /**ANCHOR: package available ? */
        let packageIndex = packages.findIndex(
            (object) => object.Id === package_id
        );

        let package = {
            packageType: $("#packageType").val(),
            Id: package_id,
            packageName: $.trim(
                $("#packageType option:selected").text().split(/\s/).join(" ")
            ),
            packageWeight: Number(
                parseFloat($("#packageWeight").val())
            ).toFixed(2),
            packageLength: Number(
                parseFloat($("#packageLength").val())
            ).toFixed(2),
            packageWidth: Number(parseFloat($("#packageWidth").val())).toFixed(
                2
            ),
            packageHeight: Number(
                parseFloat($("#packageHeight").val())
            ).toFixed(2),
            packageVolume: Number(
                parseFloat($("#packageHeight").val()) *
                    parseFloat($("#packageWidth").val()) *
                    parseFloat($("#packageLength").val())
            ).toFixed(2),
            packageVolumeWeight:
                Number(
                    parseFloat($("#packageHeight").val()) *
                        parseFloat($("#packageWidth").val()) *
                        parseFloat($("#packageLength").val())
                ).toFixed(2) / 5000,
            isInsured: $("#insuranceCheckBox").is(":checked") ? 1 : 0,
            barcodeIndicator: $("#barcodeIndicator").is(":checked") ? 1 : 0,
            declaredValueForCarriage: Number(
                parseFloat($("#declaredValueForCarriage").val())
            ).toFixed(2),
            declaredValueForCarriageCurr: ServiceType.startsWith("Local")
                ? "KES"
                : "USD",
            referenceOne: $("#referenceOne").val(),
            referenceTwo: $("#referenceTwo").val(),
            volumetricWeight: Number($("#volumetricWeight").val()).toFixed(4),
            chargeableWeight: Number($("#chargeableWeight").val()).toFixed(2),
            hsCode: $("#hsCode").val() || "",
            serviceClass: $("#serviceClassToggle").val() || "",
        };
        // console.log("Package:- " + package);
        if (packages.length >= 1 && $("#packageType").val() == "01") {
            swal({
                title: "Waring !!",
                text: "Only one package allowed for EXpress Envelope.",
                icon: "warning",
            });
        } else {
            let endVal = $("#packageQuantity").val() ?? 1;
            for (let index = 0; index < endVal; index++) {
                /* console.log('updating package'); */
                /*packages.id = package_id;*/
                packages.push(package);
                /*packages.id = '';*/
            }
            swal({
                title: "Success !!",
                text: "Your Package has been updated.",
                icon: "success",
            });

            createPackageUI(packages);
            /*Clear package  summary*/
            clearPackageSummary();
            /*Calculate the package summary*/
            packageSummary();
            /*TODO: clear the UI*/
        }
    }
}

/**
 *
 * @param packageArray
 */
function createPackageUI(packageArray) {
    /*Remove everything from the package then add new array*/
    $(".packages").empty();
    packageArray.forEach(function (package, index, arr) {
        let packageName = package.packageName;

        // Assign the packageName to an input field with ID `packageNameInput`
        $("#packageTypeName").val(packageName);
        $("#packageType").val(packageName);

        let packageDisp = `<fieldset class="">
                                <div class="row package border m-1 p-0 rounded bg-gradient-light text-small fs-7">
                                    <div class=" col-md-4 p-1">
                                        Size: <span id="packageSize">${package.packageLength}(L)${package.packageWidth}(W)${package.packageHeight}(H)</span>
                                    </div>
                                    <div class=" col-md-4 p-1 fs-3 text-left">
                                        Volume Weight: <span id="volumetricWeight">${package.volumetricWeight}(KG)</span>
                                    </div>
                                    <div class=" col-md-3 p-0" style="">
                                        Weight: <span id="package_Weight">${package.packageWeight}(KG)</span>
                                    </div>
                                    <div class="col-md-1 p-0 text-right" style="">
                                        <a href="#" id='${index}' onclick="editPackage('${index}')" class="editPackage text-warning">
                                            <i class="icofont-edit-alt"></i>
                                        </a>
                                        <a href="#"  id='${index}' packageID="${package.Id}" onclick="deletePackage('${index}')" class="deletePackage text-danger">
                                            <i class="icofont-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </fieldset>`;
        $("#displayPackages").append(packageDisp);
    });
}

/**
 *
 */
function packageSummary(serviceClass) {
    /*Get the total number of packages and sum of chargeable weight*/
    let totalPackages = packages.length;
    let totalChargeableWeight = 0;
    let totalVolumeWeight = 0;
    let totalDeclaredValue = 0;
    let isInsured = 0;
    let totalVolume = 0;
    let totalPackageWeight = 0;

    $.map(packages, function (val, i) {
        /**/
        totalChargeableWeight += parseFloat(val.chargeableWeight);
        totalVolumeWeight += parseFloat(
            parseFloat(val.volumetricWeight).toFixed(3)
        );
        totalDeclaredValue += parseFloat(
            parseFloat(val.declaredValueForCarriage).toFixed(2)
        );
        isInsured += parseFloat(val.isInsured);
        totalVolume += parseFloat(parseFloat(val.packageVolume).toFixed(3));
        totalPackageWeight += parseFloat(
            parseFloat(val.packageWeight).toFixed(3)
        );
    });
    /* console.log('total declared val ' + totalDeclaredValue); */
    /*let totalchgweight = ((totalVolumeWeight > totalPackageWeight) ? totalVolumeWeight : totalPackageWeight);*/

    $("#totalPackages").text(totalPackages);
    /*(totalVolumeWeight > totalPackageWeight) ? totalVolumeWeight : totalPackageWeight*/
    $("#totalChargeableWeight").text(Number(totalChargeableWeight).toFixed(3));
    $("#totalVolumeWeight").text(Number(totalVolumeWeight).toFixed(3));
    $("#totalPackageWeight").text(Number(totalPackageWeight).toFixed(3));
    $("#totalDeclaredValue").text(formatCurrency(totalDeclaredValue ?? 0.0));
    /*((totalVolumeWeight > totalPackageWeight) ? totalVolumeWeight : totalPackageWeight)+' KG'*/
    /* console.log(totalChargeableWeight);*/
    $("#chgWeightTblDisp").text(totalChargeableWeight + " KG");

    /*Add package summary to the packages array for revenue calculation*/
    package_summary = [];
    package_summary.push({
        totalPackages: totalPackages,
        totalPackageWeight: totalPackageWeight,
        totalChargeableWeight: totalChargeableWeight,
        totalVolumeWeight: totalVolumeWeight,
        totalVolume: totalVolume,
        totalDeclaredValue: totalDeclaredValue,
        isInsured: isInsured > 0 ? 1 : 0,
        // By Amay - 23-11-2023 replace getDocumentType --> getServiceClass
        docType: ServiceType.startsWith("Local")
            ? ["ExpSaverO", ""]
            : getServiceClass(serviceClass),
        //'docType': (ServiceType.startsWith('Local')) ? ['ExpSaverO', ''] : getServiceClass(totalChargeableWeight),
    });
    // console.log(package_summary);
}

/**
 *
 * @param pkg_id
 */
function deletePackage(pkg_id) {
    swal({
        title: "Confirm Delete Package ??",
        text: "Package Will Be Removed From Shipment",
        buttons: ["No", "Yes"],
        icon: "warning",
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            /*pop it from the array*/
            let deletedArray = packages.splice(pkg_id, 1);
            /*if package id is set delete it in the db*/
            if (deletedArray[0].Id != undefined || deletedArray[0].Id != null) {
                $.ajax({
                    url: "/package/delete",
                    type: "post",
                    dataType: "json",
                    data: {
                        packageID: deletedArray[0].Id,
                    },
                    success: function (response) {
                        if (response.status) {
                            swal({
                                title: response.title.toUpperCase(),
                                text: response.message,
                                icon: response.title,
                            });
                            /*TODO: remove the package id from input*/
                            $("#packageId").val("");
                        }
                    },
                    error: function (error) {
                        console.error(error);
                    },
                });
            }
            /*Reload the packages*/
            createPackageUI(packages);
            clearPackageSummary();
            packageSummary();
            /*swal("Deleted!!", "Your Package has been deleted!", "success");*/
        }
    });
}

/**
 *
 * @param pkg_id
 */
function editPackage(pkg_id) {
    /*Check if there is input before overwriting*/
    swal({
        title: "Confirm Edit Package",
        icon: "warning",
        text: "This action will overite any input in the Package Details Section.",
        dangerMode: true,
        buttons: ["Cancel", "Okay"],
    }).then((overwrite) => {
        if (overwrite) {
            clearPackageSummary();
            /*update identicalpackages to 1*/
            $("#packageQuantity").val(1);
            /*Get current package index*/
            let editPackage = packages[pkg_id];

            /*Repopulate the form*/
            $("#packageType").val(editPackage.packageType);
            $("#packageId").val(editPackage.Id ?? "");

            $("#packageWeight").val(editPackage.packageWeight).change();
            $("#packageLength").val(editPackage.packageLength).change();
            $("#packageWidth").val(editPackage.packageWidth).change();
            $("#packageHeight").val(editPackage.packageHeight).change();

            $("#insuranceCheckBox").prop(
                "checked",
                editPackage.isInsured == true ? true : false
            );
            $("#barcodeIndicator").prop(
                "checked",
                editPackage.barcodeIndicator == true ? true : false
            );
            $("#declaredValueForCarriage").val(
                editPackage.declaredValueForCarriage
            );
            $("#referenceOne").val(editPackage.referenceOne);
            $("#referenceTwo").val(editPackage.referenceTwo);
            let volWeight =
                (editPackage.packageLength *
                    editPackage.packageWidth *
                    editPackage.packageHeight) /
                5000;
            $("#volumetricWeight").val(volWeight);
            $("#chargeableWeight").val(
                volWeight > editPackage.packageWeight
                    ? volWeight
                    : editPackage.packageWeight
            );
            $("#hsCode").val(editPackage.hsCode);

            /*Remove package from the array because it will be pushed again*/
            packages.splice(pkg_id, 1);

            /*Reload the packages*/
            createPackageUI(packages);

            packageSummary();
            /*Update the packageId on the update button*/
            $(".updatePackage").attr("id", pkg_id);
        }
    });
}

function validatePackge() {
    let package_type = $("#packageType option:selected").val();
    let isValid = true;

    let package_weight = parseFloat($("#packageWeight").val());
    let package_length = parseFloat($("#packageLength").val());
    let package_width = parseFloat($("#packageWidth").val());
    let package_height = parseFloat($("#packageHeight").val());
    let package_quantity = parseInt($("#packageQuantity").val());
    let declared_value = parseFloat($("#declaredValueForCarriage").val());
    let rate_currency = $("#currency-input").val();

    let description_of_goods = $("#descriptonOfGoods").val();

    console.log("🔍 Validation Started");
    console.log("package_type:", package_type);
    console.log("weight:", package_weight);
    console.log("length:", package_length);
    console.log("width:", package_width);
    console.log("height:", package_height);
    console.log("quantity:", package_quantity);
    console.log("declared_value:", declared_value);
    console.log("currency:", rate_currency);
    console.log("description_of_goods:", description_of_goods);

    /* Package Type */
    if (!package_type || package_type === "") {
        console.log("❌ Invalid: Package Type missing");
        $("#packageType").addClass("is-invalid");
        isValid = false;
    } else {
        $("#packageType").removeClass("is-invalid");
    }

    /* Package Weight */
    if (!package_weight || isNaN(package_weight) || package_weight <= 0) {
        console.log("❌ Invalid: Package Weight missing/invalid");
        $("#packageWeight").addClass("is-invalid");
        isValid = false;
    } else {
        $("#packageWeight").removeClass("is-invalid");
    }

    /* Dimensions (only if type is 02) */
    if (package_type === "02") {
        if (!package_length || isNaN(package_length) || package_length <= 0) {
            console.log("❌ Invalid: Package Length missing/invalid");
            $("#packageLength").addClass("is-invalid");
            isValid = false;
        } else {
            $("#packageLength").removeClass("is-invalid");
        }

        if (!package_width || isNaN(package_width) || package_width <= 0) {
            console.log("❌ Invalid: Package Width missing/invalid");
            $("#packageWidth").addClass("is-invalid");
            isValid = false;
        } else {
            $("#packageWidth").removeClass("is-invalid");
        }

        if (!package_height || isNaN(package_height) || package_height <= 0) {
            console.log("❌ Invalid: Package Height missing/invalid");
            $("#packageHeight").addClass("is-invalid");
            isValid = false;
        } else {
            $("#packageHeight").removeClass("is-invalid");
        }
    }

    /* Quantity */
    if (!package_quantity || isNaN(package_quantity) || package_quantity <= 0) {
        console.log("❌ Invalid: Package Quantity missing/invalid");
        $("#packageQuantity").addClass("is-invalid");
        isValid = false;
    } else {
        $("#packageQuantity").removeClass("is-invalid");
    }

    /* Declared Value */
    if (!declared_value || isNaN(declared_value) || declared_value <= 0) {
        console.log("❌ Invalid: Declared Value missing/invalid");
        $("#declaredValueForCarriage").addClass("is-invalid");
        isValid = false;
    } else {
        $("#declaredValueForCarriage").removeClass("is-invalid");
    }

    /* Currency */
    if (rate_currency == null || rate_currency.trim() === "") {
        $("#currency-input").addClass("is-invalid");
        console.log("❌ Invalid: Currency not selected");
        isValid = false;
    } else {
        $("#currency-input").removeClass("is-invalid");
    }

    /* Description of Goods */
    if (!description_of_goods || description_of_goods.trim().length === 0) {
        console.log("❌ Invalid: Description of Goods missing");
        $("#descriptonOfGoods").addClass("is-invalid");
        isValid = false;
    } else {
        $("#descriptonOfGoods").removeClass("is-invalid");
    }

    console.log("✅ Validation Result:", isValid);

    /* Show error message if invalid */
    if (!isValid) {
        swal({
            title: "Form Error!",
            text: "Kindly check the package details form for errors.",
            icon: "error",
            dangerMode: true,
        });
    }

    return isValid;
}

function clearPackageSummary() {
    /**re init variable values */
    totalChargeableWeight = 0;
    totalVolumeWeight = 0;
    totalVolume = 0;
    totalPackageWeight = 0;
    totalDeclaredValue = 0;
    isInsured = 0;

    /**Clear package summary*/
    $("#totalPackages").text(0);
    $("#totalChargeableWeight").text("0.00");
    $("#totalVolumeWeight").text("0.0000");
    $("#totalPackageWeight").text("0.00");
    $("#totalDeclaredValue").text("0.00");
    /**Clear the Package UIv */

    /** Clear form input
    $('#packageType').val(''); */
    $("#packageWeight").val(0.0);
    $("#packageLength").val(0.0);
    $("#packageWidth").val(0.0);
    $("#packageHeight").val(0.0);
    $("#insuranceCheckBox").prop("checked", false);
    $("#barcodeIndicator").prop("checked", false);
    $("#declaredValueForCarriage").val("");
    $("#referenceOne").val("");
    $("#referenceTwo").val("");
    $("#volumetricWeight").val(0.0);
    $("#chargeableWeight").val(0.0);
    $("#hsCode").val("");
}

/*Format Currency*/
function formatCurrency(total) {
    if (total < 0 && isNaN(total)) {
        total = Math.abs(total);
    }
    return parseFloat(total, 10)
        .toFixed(2)
        .replace(/(\d)(?=(\d{3})+\.)/g, "$1,")
        .toString();
}

/**
 *
 * @param float_num
 * @returns {number}
 */
function calculateRound(float_num) {
    let int_part = Math.trunc(float_num); /** int part */
    let round = 1 - Number((float_num - int_part).toFixed(2));
    return round >= 1 ? 0 : round;
}

function processTransactionCharges() {
    /*show back charges row*/
    $("#bankTr").removeClass("d-none");
    /* apply bank charges*/
    /*get the total charge*/
    let total_payable = parseFloat(
        $(".totalPayableTblDisp").text().replace(",", "")
    );
    /*apply the bank charge*/
    let card_charge = total_payable * parseFloat(bank_charges);
    $("#cardRate").html("@ " + parseFloat(bank_charges) * 100 + "%");
    /*update transactionAmount input*/
    $("#transactionAmount").val(card_charge);
    /*update the bank charge column cardChargeTblDisp*/
    $(".cardChargeTblDisp").text(formatCurrency(card_charge));
    /**calculate total payable amount*/
    let total_amount_payable_float = total_payable + card_charge;
    /*recalculate round*/
    let round = calculateRound(total_amount_payable_float);
    /*update round input and cell */
    $("#roundAmnt").val(round);
    $(".roundTblDisp").text(formatCurrency(round));
    /*update the total amount payable charge cell totalAmntroundTblDisp*/
    let total_amount_payable_int = Number(
        total_amount_payable_float + round
    ).toFixed();
    $(".totalAmntroundTblDisp").text(formatCurrency(total_amount_payable_int));
    /*Update NetAmountPayable*/
    $("#netAmountPayable").val(total_amount_payable_int);
}

function reverseTransactionCharges() {
    $("#bankTr").addClass("d-none");
    /*? reverse the transaction charges*/
    /*get the total*/
    let total_payable = parseFloat(
        $(".totalPayableTblDisp").text().replace(",", "")
    );
    /*? calculate the round*/
    let round = calculateRound(total_payable);
    /*update round input and cell */
    $("#roundAmnt").val(round);
    $(".roundTblDisp").text(formatCurrency(round));
    /* calculate the total amount payable */
    let total_amount_payable = total_payable + round;
    /*Update the total amount payable */
    $(".totalAmntroundTblDisp").text(formatCurrency(total_amount_payable));
    /*Update NetAmountPayable*/
    $("#netAmountPayable").val(total_amount_payable);
    /*update transactionAmount input*/
    $("#transactionAmount").val("0.00");
}

/**
 *
 * @param pkgWeight
 * @returns {string[]}
 */
function getDocumentType() {
    // console.log("DocType:-" + serviceClass);
    let packageType = $("#packageType option:selected").val();
    let prio_eco = $("#serviceClassToggle option:selected").val();

    // console.log("Prio_Eco" + prio_eco);
    // let prio_eco = serviceClass
    if (packageType == "01" && prio_eco == "PRIORITY") {
        // letter & priority
        sc = "ExpSaverL";
        // return ["ExpSaverL", "Letter"];
    }

    if (packageType == "01" && prio_eco == "ECONOMY") {
        // letter & ecnonomy
        sc = "ExpSaveLEO";
        // return ["ExpSaveLEO", "Letter"];
    }

    if (packageType == "02" && prio_eco == "PRIORITY") {
        // non-document & priority
        sc = "ExpSaver";
        // return ["ExpSaver", "Non-Document"];
    }

    if (packageType == "02" && prio_eco == "ECONOMY") {
        // non-document & ecnonomy
        sc = "ExpSaverEO";
        // return ["ExpSaverEO", "Non-Document"];
    }

    if (packageType == "03" && prio_eco == "PRIORITY") {
        // non-document & priority
        sc = "PakSaver";
        // return ["ExpSaver", "Non-Document"];
    }

    if (packageType == "03" && prio_eco == "ECONOMY") {
        // non-document & ecnonomy
        sc = "PakSaverEO";
        // return ["ExpSaverEO", "Non-Document"];
    }
}

// $(() => {
/*set package Type name*/
$("#packageTypeName").val($("#packageType option:selected").text());
// $("#documentType").on("change", function () {
//     let text = getDocumentType($("#chargeableWeight").val())[1];
//     $("#documentTypeTblDisp").text(text);
// });

/*Number input formatter*/
document.querySelector(".number_input").addEventListener(
    "focus",
    function (evt) {
        evt.target.select();
        if ("ontouchstart" in window) {
            setTimeout(function () {
                evt.target.setSelectionRange(0, 9999);
            }, 1);
        }
    },
    true
);

$(".num_input").number(true, 2);

/*payment terms on change*/
$("#paymentTermsTblDisp").text($("#paymentTerms option:selected").text());
/**/ $("#paymentTerms").on("change", function () {
    let text = $("#paymentTerms option:selected").text();
    $("#paymentTermsName").val(text);
    $("#paymentTermsTblDisp").text(text);
});

$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

/*Finish Button*/
let btnSave = $(
    '<button type="button" data-toggle="tooltip" title="Save For Later"></button>'
)
    .css("background-color", "blue")
    .text("Save")
    .addClass("btn btn-info save d-none")
    .on("click", function (e) {
        e.preventDefault();
        console.log("Save button clicked ✅");

        /* validate at least step one */
        let validStepOne = validateStepOne();
        let validStepTwo = validateStepTwo();
        let validStepThree = validateStepThree();

        console.log("Validation results:", {
            stepOne: validStepOne,
            stepTwo: validStepTwo,
            stepThree: validStepThree,
        });

        /* If package is empty add */
        console.log("Packages length:", packages.length);
        if (packages.length == 0) {
            console.log("No packages found → calling addPackage()");
            status = addPackage();
            console.log("addPackage() returned:", status);

            if (!status) {
                console.warn("Package could not be added ❌");
                swal({
                    title: "Info ",
                    text: "Kindly add the package to save",
                    icon: "info",
                });
                return false;
            }
            return false;
        }

        if (validStepOne && validStepTwo && validStepThree) {
            console.log("All validations passed → submitting form");
            $("form").append('<input type="hidden" name="save" value="true"/>');
            $("form").submit();
        } else {
            console.warn("Validation failed ❌ - Form not submitted");
            swal({
                title: "Form Data not saved !!",
                text: "Ensure Step one, two and three are filled.",
                icon: "info",
            });
            return false;
        }
    });


/*Complete Button*/
let btnComplete = $('<button title="Process Shipment"></button>')
    .text("Submit")
    .css("background-color", "green")
    .addClass("btn btn-success d-none complete")
    .on("click", function (e) {
        e.preventDefault();
        let transID = $("#transactionID");
        /* console.log('hit'); */
        if (transID.val().length == 0) {
            transID.addClass("is-invalid");
        } else if (
            $("#waybillno").val() != undefined &&
            $("#waybillno").val().length == 0
        ) {
            $("#waybillno").addClass("is-invalid");
        } else {
            transID.removeClass("is-invalid");
            /*play();*/
            /*Confirm upload*/
            swal({
                title: "Confirm !!",
                text: ServiceType.startsWith("Local")
                    ? "Create Local Shipment ?"
                    : "On Confirm the shipment will be submitted and no Charges will be allowed.",
                icon: "info",
                buttons: [true, "Confirm"],
                dangerMode: false,
            }).then((willDelete) => {
                if (willDelete) {
                    /*Append complete input to form*/
                    $("form").append(
                        '<input type="hidden" name="complete" value="true"/>'
                    );
                    $("form").submit();
                } else {
                }
            });
        }
    });

function play() {
    /*Beep_3_alert*/
    let url = "/audio/Beep.mp3";
    /*https://media.geeksforgeeks.org/wp-content/uploads/20190531135120/beep.mp3*/
    var audio = new Audio(url);
    audio.play();
}

// // /*get selected shipfrom country
//     let shipFromCountryOrTerritoryoption = $('#shipFromCountryOrTerritory option:selected');
// // /*Assign the isd to the code option
//         $('#shipFromPhoneNumberCode').append('<option value='+shipFromCountryOrTerritoryoption.attr('isd')+' selected>'+shipFromCountryOrTerritoryoption.attr('isd')+' '+shipFromCountryOrTerritoryoption.attr('code')+'</option>');

// Listen for changes in the Ship From Country or Territory dropdown
$("#shipFromCountryOrTerritory").change(function () {
    // Get the selected option from Ship From Country or Territory
    let shipFromCountryOrTerritoryOption = $(
        "#shipFromCountryOrTerritory option:selected"
    );

    // Extract the ISD code and country code from the selected option
    let isdCode = shipFromCountryOrTerritoryOption.attr("isd");
    let countryCode = shipFromCountryOrTerritoryOption.attr("code");

    // Clear the existing options in Ship From Phone Number Code dropdown
    $("#shipFromPhoneNumberCode").empty();

    // Append the new option with the ISD code and country code
    $("#shipFromPhoneNumberCode").append(
        '<option value="' +
            isdCode +
            '" selected>' +
            isdCode +
            " " +
            countryCode +
            "</option>"
    );
});

/*get selected shipto country*/
let shipToCountryOrTerritoryoption = $(
    "#shipToCouantryOrTerritory option:selected"
);
let shipToCountryCode = $("#shipToCountryOrTerritory option:selected").attr(
    "code"
);
//  defaults for edit shipment operation
if (shipToCountryCode !== undefined) {
    setCountryPhoneCode(shipToCountryCode);
}
// setZipcodeValidation(shipToCountryOrTerritoryoption);
// populateCitites(shipToCountryCode);

$("#shipToCountryOrTerritory").on("change", function () {
    setCountryPhoneCode(
        $("#shipToCountryOrTerritory option:selected").attr("code")
    );

    /*// setZipcodeValidation($('#shipToCountryOrTerritory option:selected'));
         surchargeCheck($('#shipToCountryOrTerritory option:selected').attr('code'), $('#shipToPostalZipCode').val()); */

    shipToCountryCode = $("#shipToCountryOrTerritory option:selected").attr(
        "code"
    );

    populateCitites(shipToCountryCode);

    let id = $("#shipToCountryOrTerritory option:selected").attr("id");

    $("#destinationCountryTblDisp").text(
        $("#shipToCountryOrTerritory option:selected").text()
    );

    $("#shipToCountryID").val(id);
    $("#shipToCountryCode").val(shipToCountryCode);

    if (jQuery.inArray(shipToCountryCode, requiredStateProvinceArray) >= 0) {
        /*show the required asteric on province/Status*/
        toggleStateProvince(
            $("#shipToProvinceStateRequired"),
            $("#shipToProvinceState")
        );
        toggleStateProvince(
            $("#shipToPostalZipCodeRequired"),
            $("#shipToPostalZipCode")
        );
    } else {
        $("#shipToProvinceStateRequired").addClass("d-none");
        $("#shipToPostalZipCodeRequired").addClass("d-none");
        $("#shipToProvinceState").removeAttr("required");
        $("#shipToPostalZipCode").removeAttr("required");
    }

    //Get Ports
    $.ajax({
        url: "/default_port", // Route to fetch data
        type: "GET",
        data: {
            country_code: shipToCountryCode,
        },
        success: function (data) {
            // console.log("Port TO:-", data);
            if (data.status === "success") {
                // Populate input fields with response data
                $("#shipToPODCode").val(data.port_code);
                $("#shipToPOD").val(data.port_name);
                $("#shipToPODId").val(data.port_id);
            } else {
                alert(data.message); // Show error message
            }
        },
        error: function () {
            alert("Failed to retrieve Default Port.");
        },
    });
});

let cc = $("#shipToCountryOrTerritory option:selected").attr("code");
let sc = $("#shipToCountryOrTerritory option:selected").attr(
    "surcharge_criteria"
);
let zcode =
    sc == "Zipcode" ? $("#shipToPostalZipCode").val() : $("#shipToCity").val();

/* surchargeCheck(cc, zcode); */

function setZipcodeValidation(countrycode) {
    let countryCode = countrycode.attr("code");
    $.ajax({
        url: "/zipcode/validation",
        type: "get",
        dataType: "JSON",
        data: {
            countryCode: countryCode,
            _token: "{{ csrf_token() }}",
        },
        success: function (response) {
            $("#shipToPostalZipCode").prop("min", response.minLength);
            $("#shipToPostalZipCode").prop("max", response.maxLength);
        },
        error: function (error) {
            console.error(error);
        },
    });
}

function surchargeCheck(countrycode, zipcode) {
    $("#smartwizard").smartWizard("loader", "show");
    let surchargeCriteria = $("#shipToCountryOrTerritory option:selected").attr(
        "surcharge_criteria"
    );
    if (
        surchargeCriteria == null ||
        surchargeCriteria == undefined ||
        surchargeCriteria == "null"
    ) {
        $("#areaTblSurcharge").html("<span>Surcharge Not Applicable</span>");
        $("#surchargeRequired").val(false);
        $("#surchargeType").val("");
    } else {
        let data = {
            countryCode: countrycode,
            zipCode:
                surchargeCriteria == "Zipcode"
                    ? $("#shipToPostalZipCode").val()
                    : $("#shipToCity").val(),
            criteria: surchargeCriteria == "Zipcode" ? "ZIpCode" : "City",
        };
        if (countrycode && zipcode) {
            $.ajax({
                url: "/surcharge/check",
                type: "get",
                dataType: "json",
                data: data,
                success: function (response) {
                    if (response.surcharge) {
                        /*$('#surchargeTblRow').removeClass('d-none');*/
                        $("#areaTblSurcharge").html(
                            "<span>" +
                                (response.type ?? "") +
                                " " +
                                response.remark +
                                "</span>"
                        );
                        $("#surchargeRequired").val(response.surcharge);
                        $("#surchargeType").val(response.type);
                        /*TODO: disable the submit button before the surcharge executes*/
                    } else {
                        /*$('#surchargeTblRow').addClass('d-none');*/
                        $("#areaTblSurcharge").html(
                            "<span>" + response.remark + "</span>"
                        );
                        $("#surchargeRequired").val(response.surcharge);
                        $("#surchargeType").val(response.type);
                    }
                },
                error: function (error) {
                    console.error(error);
                },
            });
        }
    }
    $("#smartwizard").smartWizard("loader", "hide");
}

function populateCitites(countrycode) {
    $.ajax({
        url: "/aramex/cities",
        type: "post",
        data: { country_code: countrycode },
        dataType: "json",
        success: function (response) {
            /*console.log(response);*/
            $("#shipToCityList").empty();

            $.each(response, function (key, valueObj) {
                $("#shipToCityList").append(
                    '<option value="' + valueObj + '">' + valueObj + "</option>"
                );
            });
        },
        error: function (err) {
            console.error(err);
        },
    });
}

/*Get all isd and select  one that has been selected on the country*/
function setCountryPhoneCode(code) {
    /*Append empty option*/
    $("#shipToPhoneNumberCode").append('<option value=""></option>');
    /*Clear the options*/
    $("#shipToPhoneNumberCode option:not(:first)").remove();
    $.ajax({
        url: "/country/list",
        type: "GET",
        success: function (response) {
            response.forEach((element) => {
                /*console.log(element)*/
                /*Selected option*/
                let selected = element.CountCode == code ? "selected" : "";
                /*Append the list to the shipto selecte*/
                $("#shipToPhoneNumberCode").append(
                    "<option value=" +
                        element.ISDCode +
                        " " +
                        selected +
                        ">" +
                        element.ISDCode +
                        " " +
                        element.CountCode +
                        "</option>"
                );
            });
        },
    });
}

/*Toggle finish and complete buttons
    btnFinish.hide();*/
/*btnComplete.hide();*/
/*Prevent enter key press on the form */
$(window).keydown(function (event) {
    if (event.keyCode == 13) {
        event.preventDefault();
        return false;
    }
});

/* smartwiz initialization */
$("#smartwizard").smartWizard({
    selected: 0,
    /* Initial selected step, 0 = first step*/
    theme: "arrows",
    /* theme for the wizard, related css need to include for other than default theme*/
    justified: true,
    /* Nav menu justification. true/false*/
    darkMode: false,
    /* Enable/disable Dark Mode if the theme supports. true/false*/
    autoAdjustHeight: true,
    /* Automatically adjust content height*/
    cycleSteps: false,
    /* Allows to cycle the navigation of steps*/
    backButtonSupport: true,
    /* Enable the back button support*/
    enableURLhash: false,
    /* Enable selection of the step based on url hash*/
    transition: {
        animation: "slide-swing",
        /* Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing*/
        speed: "300",
        /* Transion animation speed*/
        easing: "" /* Transition animation easing. Not supported without a jQuery easing plugin*/,
    },
    toolbarSettings: {
        toolbarPosition: "bottom",
        /* none, top, bottom, both*/
        toolbarButtonPosition: "center",
        /* left, right, center*/
        showNextButton: true,
        /* show/hide a Next button*/
        showPreviousButton: true,
        /* show/hide a Previous button*/
        toolbarExtraButtons: [
            btnSave,
            btnComplete,
        ] /* Extra buttons to show on toolbar, array of jQuery input/buttons elements*/,
    },
    anchorSettings: {
        anchorClickable: false,
        /* Enable/Disable anchor navigation*/
        enableAllAnchors: true,
        /* Activates all anchors clickable all times*/
        markDoneStep: true,
        /* Add done state on navigation*/
        markAllPreviousStepsAsDone: true,
        /* When a step selected by url hash, all previous steps are marked done*/
        removeDoneStepOnNavigateBack: true,
        /* While navigate back done step after active step will be cleared*/
        enableAnchorOnDoneStep: true /* Enable/Disable the done steps navigation*/,
    },
    keyboardSettings: {
        keyNavigation: false,
        /* Enable/Disable keyboard navigation(left and right keys are used if enabled)*/
        keyLeft: [37],
        /* Left key code*/
        keyRight: [39] /* Right key code*/,
    },
    lang: {
        /* Language variables for button*/
        next: "Next",
        previous: "Previous",
    },
    disabledSteps: [],
    /* Array Steps disabled*/
    errorSteps: [],
    /* Highlight step with errors*/
    hiddenSteps: [],
    /* Hidden steps*/
    goToStep: function (stepNum) {
        this._showStep(stepNum);
    },
});

let status = false;

/* Initialize the leaveStep event*/
$("#smartwizard").on(
    "leaveStep",
    function (e, anchorObject, currentStepIndex, nextStepIndex, stepDirection) {
        // console.log("leaving " + currentStepIndex);

        if (currentStepIndex == 0 && stepDirection === "forward") {
            let validStepOne = validateStepOne();
            if (!validStepOne) {
                return false;
            }
        }
        // SHIP-TO VALIDATION
        if (currentStepIndex == 1 && stepDirection === "forward") {
            let validStepTwo = validateStepTwo();
            if (!validStepTwo) {
                return false;
            }
            //     else {
            //         /**TODO: only check surcharge for export*/
            //         /* surchargeCheck($('#shipToCountryOrTerritory option:selected').attr('code'), $('#shipToPostalZipCode').val()); */
            //         // $('#smartwizard').smartWizard("loader", "show");
            //         // console.log("status " + getStatus());
            //         /* Address validation ARAMEX*/
            //         return validateAramexAddress(function (params) {
            //             if (!params) {
            //                 return false;
            //             } else {
            //                 e.preventDefault();
            //                 e.stopPropagation();
            //                 $('.save').removeClass('d-none');
            //                 $('#smartwizard').smartWizard("goToStep", 2, true);
            //             }
            //         });
            //     }
        }

        // SHOW THE COMPLETE BUTTON
        $(".complete").addClass("d-none");

        // PACKAGE INFORMATION VALIDATION
        if (currentStepIndex == 2 && stepDirection === "forward") {
            $(".save").removeClass("d-none");
            let validStepThree = validateStepThree();

            if (!validStepThree) {
                return false;
            } else {
                /*If package weight, legnth, width and height is not 0
                console.log($('#packageLength').val(),$('#packageWidth').val(),$('#packageHeight').val(), $('#packageWeight').val())*/
                if (
                    $("#packageLength").val() > 0 ||
                    $("#packageWidth").val() > 0 ||
                    $("#packageHeight").val() > 0 ||
                    $("#packageWeight").val() > 0
                ) {
                    let confirmed = confirm(
                        "Confirm All Packages are updated. !! Only added/updated packages will be processed. Do you wish to proceed ?"
                    );
                    if (!confirmed) {
                        return false;
                    }
                }

                // let st = $("#serviceType").val();
                // console.log(st)// export / local
                let process_contract = processContract();

                /*console.log(process_contract);*/
                // let attr = $('#packageWeight').attr('required');
                // let check = typeof attr !== 'undefined' && attr !== false;
                if (process_contract) {
                    $(".complete").removeClass("d-none");
                } else {
                    if ($("#packageType").val() == "02") {
                        swal({
                            title: "Something Is not Right",
                            text: "Kindly check ship from and ship to Information and ensure Packages are added.",
                            icon: "warning",
                        });

                        // $('#smartWizard').goToStep(3);
                    }
                    $(".overlay").hide();
                    return false;
                }
            }
        }

        if (anchorObject.prevObject.length - 1 == nextStepIndex) {
            $(".save").removeClass("d-none");
        } else {
        } /**/
        /*Show the loader*/
        $("#smartwizard").smartWizard("loader", "show");
        return true;
    }
);

/**aramex address validation */
function validateAramexAddress(updateStatus) {
    let address = {
        line1: $("#shipToAddressLineOne").val(), // optional (Passing it is recommended)
        line2: $("#shipToAddressLineTwo").val(), // optional
        line3: "", // optional
        country_code: $("#shipToCountryOrTerritory option:selected").attr(
            "code"
        ),
        postal_code: $("#shipToPostalZipCode").val(), // optional
        city: $("#shipToCity").val(),
    };
    /**/
    /*  disable the next button */
    $(".overlay").show();
    $.ajax({
        url: "/aramex/validate-address",
        type: "POST",
        async: true,
        data: address,
        dataType: "json",
        success: function (response) {
            /*console.log(response); */
            $(".overlay").hide();
            if (response.status == 1) {
                status = true;
                updateStatus(true);
            } else {
                swal({
                    title: "Error !!",
                    text: response.message,
                    icon: "warning",
                    button: "Okay",
                    /*dangerMode: true,*/
                });
                status = false;
                updateStatus(false);
                return false;
            }
        },
        error: function (err) {
            $(".overlay").hide();
            swal({
                title: "Error !!",
                text: "Something is not Quite Right !!",
                icon: "warning",
                button: "Okay",
                /*dangerMode: true,*/
            });
            console.error(err);
            status = false;
            updateStatus(false);
            return false;
        },
    });
    return status;
}

function updateStatus(param) {
    status = param;
}
function getStatus() {
    return status;
}

let data = {};
let wt = 0;

/*Process contract details*/
function processContract() {
    let status = true;
    /* Get Scm rates and charges*/

    let val = "";
    let curr = "";
    if (isInsured) {
        val = totalDeclaredValue.totalDeclaredValue;
        curr =
            ServiceType === "Local" || ServiceType === "LocalD" ? "KES" : "USD";
    }
    /*If the package is empty add*/
    let attr = $("#packageWeight").attr("required");
    let check = typeof attr !== "undefined" && attr !== false;

    if ($("#packageType").val() == "01" && check) {
        status = addPackage();
        if (!status) {
            return false;
        }
    }

    wt =
        totalChargeableWeight != 0
            ? totalChargeableWeight
            : package_summary[0]?.totalChargeableWeight;
    let prio_eco = $("#serviceClassToggle option:selected").val();
    let ser_clas = getServiceClass(prio_eco);

    $("#serviceClass").val(ser_clas);

    data = {
        ClientCode: $("#shippersAccountNumber").val(),
        OriginCountry: ServiceType.startsWith("Local")
            ? $("#shipFromProvinceStateCode").val() ?? "N01"
            : $("#shipFromCountryCode").val(),
        DestCountryCode: ServiceType.startsWith("Local")
            ? $("#shipToProvinceStateCode").val()
            : $("#shipToCountryCode").val(), //sc[0].toUpperCase()+ sc.slice(1)
        // 'ServiceClass': (ServiceType.startsWith('Local')) ? 'ExpSavero' : getDocumentType(wt)[0],
        ServiceClass: ServiceType.startsWith("Local") ? "ExpSaverO" : ser_clas,
        ServiceType: ServiceType.startsWith("Export") ? "Export" : "Local",
        WeightinKG: parseFloat(wt),
        DeclaredValue: totalDeclaredValue, //TODO: change to total declared value
        DeclaredValueCurr: ServiceType.startsWith("Local") ? "KES" : "USD", //TODO: always usd
        ChargeType: "Revenue",
        FreightType: "Prepaid",
        InsuranceRequired: isInsured,
        surchargeCheck: 0,
        /* 'surchargeCheck': $('#surchargeRequired').val(), */
        surchargeType: "DAS",
        PackageType: $("#packageTypeName").val(),
        /* 'surchargeType': $('#surchargeType').val(), */
    };

    // console.log(data);
    $(".overlay").show();

    return get_fit_express_rates(data);
}

$("#serviceClassToggle").on("change", function () {
    let sct = $(this).val();

    let svc = getServiceClass(sct);

    // console.log(svc);

    $("#serviceClass").val(svc);
    data.$("#packageTypeName").val();

    data.ServiceClass = svc;

    $("#smartwizard").smartWizard("loader", "show");

    // packageSummary();
    return get_fit_express_rates(data);
    // if (!rate_results) {
    //     $('#serviceClassToggle').val(svc_old);
    //     $('#serviceClass').val(svc_old);
    //     data.ServiceClass = svc_old;
    // }else{
    //     svc_old = sct;
    //     svc = sct;
    // }
});

function getServiceClass(prio_eco) {
    let sc = null;

    let pt = $("#packageType").val();

    if (pt == "01" && prio_eco == "PRIORITY") {
        // letter & priority
        sc = "ExpSaverL";
    }

    if (pt == "01" && prio_eco == "ECONOMY") {
        // letter & ecnonomy
        sc = "ExpSaveLEO";
    }

    if (pt == "02" && prio_eco == "PRIORITY") {
        // non-document & priority
        sc = "ExpSaver";
    }

    if (pt == "02" && prio_eco == "ECONOMY") {
        // non-document & ecnonomy
        sc = "ExpSaverEO";
    }

    if (pt == "02" && prio_eco == "NON DOCUMENT") {
        // non-document
        sc = "ExpSaver";
    }

    if (pt == "02" && prio_eco == "DOCUMENT") {
        //document
        sc = "ExpSaverD";
    }

    if (pt == "01" && prio_eco == "LETTER") {
        //Letter
        sc = "ExpSaverL";
    }

    return sc;
}

let serviceType = $("#serviceType").val();

let shipFromPOL = $("#shipFromPOL").val();
const shipToPODInput = document.getElementById("shipToPOD");
const shipFromPOLInput = document.getElementById("shipFromPOL");

// Check if serviceType is 'Local' and hide the Port of Discharge if true
if (serviceType === "Local") {
    document.getElementById("portOfDischargeContainer").style.display = "none";
    document.getElementById("portOfLoadingContainer").style.display = "none";

    // Adjust City and Province columns to col-md-6
    document
        .getElementById("shipToCityCol")
        .classList.replace("col-md-4", "col-md-6");
    document
        .getElementById("shipToProvinceStateCol")
        .classList.replace("col-md-4", "col-md-6");

    document
        .getElementById("shipFromCityCol")
        .classList.replace("col-md-4", "col-md-6");
    document
        .getElementById("shipFromProviceStateCol")
        .classList.replace("col-md-4", "col-md-6");
    // Remove name attribute to exclude from form submission
    shipToPODInput.removeAttribute("name");
    shipFromPOLInput.removeAttribute("name");
}

// // JavaScript: AJAX to Populate Select Dropdown
// $.ajax({
//     url: "/get-service-providers", // Route to fetch data
//     type: "GET",
//     success: function (data) {
//         console.log("service providers:-", data);

//         // Clear existing options
//         $("#serviceProviders").empty();

//         // Append default "Select a provider" option
//         $("#serviceProviders").append('<option value="">Select a provider</option>');

//         // Loop through the data and populate the dropdown with providers that have 'Import' in their ServiceType
//         let providersWithImport = 0; // Counter for providers with 'Import' in ServiceType
//         $.each(data, function (key, provider) {
//             if (provider.ServiceType.includes("Import")) {
//                 $("#serviceProviders").append(
//                     '<option value="' +
//                     provider.Id +
//                     '" code="' +
//                     provider.Code +
//                     '">' +
//                     provider.Name +
//                     "</option>"
//                 );
//                 providersWithImport++; // Increment counter
//             }
//         });

//         // Show the select dropdown if providers with 'Import' are found
//         if (providersWithImport > 0) {
//             $("#serviceProviders").show();
//         } else {
//             // Provide feedback if no providers with 'Import' were found
//             $("#serviceProviders").append(
//                 '<option value="">No service providers with "Import" available</option>'
//             );
//         }

//         // Set hidden input fields when a service provider is selected
//         $("#serviceProviders").change(function () {
//             let selectedProviderId = $(this).val(); // Get the selected provider ID
//             let selectedProviderCode = $(this).find("option:selected").attr("code"); // Get the provider code

//             // Set the hidden input fields
//             $("#hiddenServiceProviderId").val(selectedProviderId);
//             $("#hiddenServiceProviderCode").val(selectedProviderCode);

//             console.log("Selected Provider ID:", selectedProviderId);
//             console.log("Selected Provider Code:", selectedProviderCode);
//         });
//     },
//     error: function () {
//         alert("Failed to retrieve service providers.");
//     },
// });

// Assume savedServiceProviderId is passed to JavaScript from the server-side
let savedServiceProviderId = $("#hiddenServiceProviderId").val();

// AJAX to Populate Select Dropdown
$.ajax({
    url: "/get-service-providers", // Route to fetch data
    type: "GET",
    success: function (data) {
        // Clear existing options
        $("#serviceProviders").empty();

        // Append default "Select a provider" option
        $("#serviceProviders").append(
            '<option value="">Select a provider</option>'
        );

        // Counter for providers with 'Import' in ServiceType
        let providersWithImport = 0;

        // Loop through the data and populate the dropdown
        $.each(data, function (key, provider) {
            if (provider.ServiceType.includes("Import")) {
                let isSelected =
                    provider.Id === savedServiceProviderId ? "selected" : "";

                $("#serviceProviders").append(
                    '<option value="' +
                        provider.Id +
                        '" code="' +
                        provider.Code +
                        '" ' +
                        isSelected +
                        ">" +
                        provider.Name +
                        "</option>"
                );
                providersWithImport++;
            }
        });

        // Show the select dropdown if providers are found or if a saved value exists
        if (providersWithImport > 0 || savedServiceProviderId) {
            $("#serviceProviders").show();
        } else {
            // If no providers found, provide feedback
            $("#serviceProviders").append(
                '<option value="">No service providers with "Import" available</option>'
            );
        }

        // Set hidden input fields when a service provider is selected
        $("#serviceProviders").change(function () {
            let selectedProviderId = $(this).val(); // Get the selected provider ID
            let selectedProviderCode = $(this)
                .find("option:selected")
                .attr("code"); // Get the provider code

            // Set the hidden input fields
            $("#hiddenServiceProviderId").val(selectedProviderId);
            $("#hiddenServiceProviderCode").val(selectedProviderCode);
        });
    },
    error: function () {
        alert("Failed to retrieve service providers.");
    },
});

let countryCode = $("#shipFromCountryCode").val();
//Get Ports
$.ajax({
    url: "/default_port", // Route to fetch data
    type: "GET",
    data: {
        country_code: countryCode,
    },
    success: function (data) {
        // console.log("Port:-", data);
        if (data.status === "success") {
            // Populate input fields with response data
            $("#shipFromPOLCode").val(data.port_code);
            $("#shipFromPOL").val(data.port_name);
            $("#shipFromPOLId").val(data.port_id);
        } else {
            alert(data.message); // Show error message
        }
    },
    error: function () {
        alert("Failed to retrieve Default Port.");
    },
});

//  function get_fit_express_rates(data) {

//    let serviceType = $("#serviceType").val();

//     //Check if service type is "import", show the dropdown if true, hide otherwise

//    if (serviceType.toLowerCase() === "import") {
//        $("#serviceProviders").show();
//        $("#serviceRates").hide();
//     } else {
//        $("#serviceProviders").hide(); // Hide the dropdown
//    }

//     return $.ajax({
//         url: "/get-fitexpress-rates",
//         type: "get",
//         async: true,
//         data: data,
//         dataType: "json",
//         beforeSend: function () {
//             console.log("beforeSend: Showing loader");
//             // Show the loader
//             $("#loader").show();
//         },
//         success: function (response) {
//             console.log("success: Hiding loader");
//             // Hide the loader
//             $("#loader").hide();

//             if (response.Status === "Failed") {
//                 swal({
//                     title: response.Status,
//                     text: response.Remark,
//                     icon: "warning",
//                     button: "Okay",
//                 });
//                 return false;
//             } else {
//                 let html = "";
//                 $.each(response, function (index, provider) {
//                     let providerDisplayName =
//                         provider.ServiceProviderName +
//                         " (" +
//                         provider.ServiceClass +
//                         ")";

//                     html +=
//                         '<div class="form-check d-flex align-items-center">';
//                     html +=
//                         '<input class="form-check-input" type="radio" name="spchangePreferredProviderCode" value="' +
//                         provider.ServiceProviderCode +
//                         "\" data-details='" +
//                         JSON.stringify(provider) +
//                         "' data-serviceclass=\"" +
//                         provider.ServiceClass +
//                         '" data-serviceproviderid="' +
//                         provider.ServiceProviderID +
//                         '">';

//                     html +=
//                         '<label class="form-check-label font-weight-500">' +
//                         providerDisplayName +
//                         "</label>";
//                     html +=
//                         '<div class="ml-auto">' +
//                         provider.BaseCurr +
//                         " " +
//                         formatCurrency(provider.TotalPayable) + // Apply currency formatting
//                         "</div>";
//                     html += "</div>";
//                 });
//                 $("#service-providers").html(html);
//                 $("#paymentTermsDisp").val(
//                     $("#paymentTerms option:selected").text()
//                 );
//                 $("#accountNo").val($("#shippersAccountNumber").val());
//                 $("#countryOfDestination").val(
//                     $("#shipToCountryOrTerritory").val()
//                 );

//                 if ($("#hiddenServiceProviderId").length === 0) {
//                     $("#service-providers").after(
//                         '<input type="hidden" id="hiddenServiceProviderId" name="ServiceProviderID">'
//                     );
//                 }

//                 if ($("#hiddenServiceProviderCode").length === 0) {
//                     $("#service-providers").after(
//                         '<input type="hidden" id="hiddenServiceProviderCode" name="ServiceProviderCode">'
//                     );
//                 }

//                 $('input[name="spchangePreferredProviderCode"]').change(
//                     function () {
//                         let details = JSON.parse($(this).attr("data-details"));
//                         let serviceClass = $(this)
//                             .attr("data-serviceclass")
//                             .toUpperCase();

//                         let serviceProviderId =
//                             $(this).data("serviceproviderid");
//                         $("#hiddenServiceProviderId").val(serviceProviderId);

//                         populateDetailsTable(details, serviceClass);

//                         let serviceClassForPackage =
//                             getServiceClass(serviceClass);
//                         let serviceClassForDoc = getDocumentType(serviceClass);

//                         packageSummary(serviceClass);

//                         // Format TotalPayable with separators
//                         $("#totalPayable").val(
//                             formatCurrency(details.TotalPayable)
//                         );
//                     }
//                 );
//             }
//         },
//         complete: function () {
//             console.log("complete: Hiding loader");
//             // Ensure loader is hidden if success callback does not execute
//             $("#loader").hide();
//         },
//         error: function (err) {
//             console.log("error: Hiding loader");
//             // Hide loader on error
//             $("#loader").hide();
//             console.error(err);
//         },
//     });

function get_fit_express_rates(data) {
    console.log("get_fit_express_rates: Function called with data:", data);

    let serviceType = $("#serviceType").val();
    console.log("get_fit_express_rates: serviceType:", serviceType);

    // Check if service type is "import", show the dropdown if true, hide otherwise
    if (serviceType.toLowerCase() === "import") {
        console.log(
            "get_fit_express_rates: Showing #serviceProviders dropdown"
        );
        $("#serviceProviders").show();
        $("#serviceRates").hide();
    } else {
        console.log("get_fit_express_rates: Hiding #serviceProviders dropdown");
        $("#serviceProviders").hide(); // Hide the dropdown
    }

    // Check if jQuery is loaded
    if (typeof $ === "undefined") {
        console.error("get_fit_express_rates: jQuery not loaded!");
        return;
    }

    console.log(
        "get_fit_express_rates: Initiating AJAX call to /get-fitexpress-rates"
    );
    return $.ajax({
        url: "/get-fitexpress-rates",
        type: "get",
        async: true,
        data: data,
        dataType: "json",
        beforeSend: function (jqXHR, settings) {
            console.log("beforeSend: Request data:", data);
            console.log("beforeSend: AJAX settings:", {
                url: settings.url,
                type: settings.type,
                data: settings.data,
            });
            console.log("beforeSend: Showing loader");
            $("#loader").show();
        },
        success: function (response) {
            console.log("success: Response:", response);
            console.log(
                "success: Number of providers:",
                response.length || (response.Status ? 0 : "N/A")
            );
            console.log("success: Hiding loader");
            $("#loader").hide();

            if (response.Status === "Failed") {
                console.log(
                    "success: Failed response with remark:",
                    response.Remark
                );
                swal({
                    title: response.Status,
                    text: response.Remark,
                    icon: "warning",
                    button: "Okay",
                });
                return false;
            } else {
                let html = "";
                $.each(response, function (index, provider) {
                    console.log("success: Processing provider:", provider);
                    let providerDisplayName =
                        provider.ServiceProviderName +
                        " (" +
                        provider.ServiceClass +
                        ")";

                    html +=
                        '<div class="form-check d-flex align-items-center">';
                    html +=
                        '<input class="form-check-input" type="radio" name="spchangePreferredProviderCode" value="' +
                        provider.ServiceProviderCode +
                        "\" data-details='" +
                        JSON.stringify(provider) +
                        "' data-serviceclass=\"" +
                        provider.ServiceClass +
                        '" data-serviceproviderid="' +
                        provider.ServiceProviderID +
                        '">';

                    html +=
                        '<label class="form-check-label font-weight-500">' +
                        providerDisplayName +
                        "</label>";
                    html +=
                        '<div class="ml-auto">' +
                        provider.BaseCurr +
                        " " +
                        formatCurrency(provider.TotalPayable) +
                        "</div>";
                    html += "</div>";
                });
                console.log(
                    "success: Generated HTML for #service-providers:",
                    html
                );
                $("#service-providers").html(html);
                $("#paymentTermsDisp").val(
                    $("#paymentTerms option:selected").text()
                );
                console.log(
                    "success: Set #paymentTermsDisp to:",
                    $("#paymentTermsDisp").val()
                );
                $("#accountNo").val($("#shippersAccountNumber").val());
                console.log(
                    "success: Set #accountNo to:",
                    $("#accountNo").val()
                );
                $("#countryOfDestination").val(
                    $("#shipToCountryOrTerritory").val()
                );
                console.log(
                    "success: Set #countryOfDestination to:",
                    $("#countryOfDestination").val()
                );

                if ($("#hiddenServiceProviderId").length === 0) {
                    console.log(
                        "success: Adding hidden input #hiddenServiceProviderId"
                    );
                    $("#service-providers").after(
                        '<input type="hidden" id="hiddenServiceProviderId" name="ServiceProviderID">'
                    );
                }

                if ($("#hiddenServiceProviderCode").length === 0) {
                    console.log(
                        "success: Adding hidden input #hiddenServiceProviderCode"
                    );
                    $("#service-providers").after(
                        '<input type="hidden" id="hiddenServiceProviderCode" name="ServiceProviderCode">'
                    );
                }

                $('input[name="spchangePreferredProviderCode"]').change(
                    function () {
                        let details = JSON.parse($(this).attr("data-details"));
                        let serviceClass = $(this)
                            .attr("data-serviceclass")
                            .toUpperCase();
                        let serviceProviderId =
                            $(this).data("serviceproviderid");
                        console.log(
                            "change: Selected provider details:",
                            details
                        );
                        console.log("change: Service class:", serviceClass);
                        console.log(
                            "change: Service provider ID:",
                            serviceProviderId
                        );

                        $("#hiddenServiceProviderId").val(serviceProviderId);
                        console.log(
                            "change: Set #hiddenServiceProviderId to:",
                            serviceProviderId
                        );

                        populateDetailsTable(details, serviceClass);
                        console.log("change: Populated details table");

                        let serviceClassForPackage =
                            getServiceClass(serviceClass);
                        let serviceClassForDoc = getDocumentType(serviceClass);
                        console.log(
                            "change: Service class for package:",
                            serviceClassForPackage
                        );
                        console.log(
                            "change: Service class for document:",
                            serviceClassForDoc
                        );

                        packageSummary(serviceClass);
                        console.log("change: Updated package summary");

                        $("#totalPayable").val(
                            formatCurrency(details.TotalPayable)
                        );
                        console.log(
                            "change: Set #totalPayable to:",
                            $("#totalPayable").val()
                        );
                    }
                );
            }
        },
        complete: function () {
            console.log("complete: Hiding loader");
            $("#loader").hide();
        },
        error: function (jqXHR, textStatus, errorThrown) {
            console.error("error: AJAX failed:", {
                status: jqXHR.status,
                statusText: textStatus,
                responseText: jqXHR.responseText,
                errorThrown: errorThrown,
            });
            console.log("error: Hiding loader");
            $("#loader").hide();
        },
    });
}

// Utility function to format currency with commas
function formatCurrency(value) {
    if (value === undefined || value === null || isNaN(value)) {
        return "0";
    }
    return parseFloat(value)
        .toFixed(2)
        .toString()
        .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Function to populate details table
function populateDetailsTable(details, serviceClass) {
    console.log("Details:", details);

    // Always update these display fields
    $(".freightTblDisp").text(formatCurrency(details.FRTBe));
    $(".fscTblDisp").text(formatCurrency(details.FSCBe));
    $(".surcharge").text(formatCurrency(details.SurchargeBase));
    $(".surchargeQty").text(formatCurrency(details.SurchargeQty));
    $(".surchargeRate").text(formatCurrency(details.SurchargeRate));
    $(".insuranceVal").text(formatCurrency(details.INS));
    $(".holdingChgQty").text(formatCurrency(details.HldChgQty));
    $(".holdingChgRate").text(formatCurrency(details.HldChgRate));
    $(".holdingChgBase").text(formatCurrency(details.HldChgBase));

    // Update original values with backend data, rounded to 2 decimal places
    originalSubTotal = parseFloat(
        parseFloat(details.SubTotal || 0.0).toFixed(2)
    );
    originalVat = parseFloat(parseFloat(details.VATBe || 0.0).toFixed(2));
    originalTotal = parseFloat(parseFloat(details.Total || 0.0).toFixed(2));
    originalRoundedTotal = parseFloat(
        parseFloat(details.TotalPayable || 0.0).toFixed(2)
    );

    console.log("✅ Updated original values from backend:", {
        originalSubTotal,
        originalVat,
        originalTotal,
        originalRoundedTotal,
    });

    // Update fields that are not discount-sensitive
    $("#freight").text(formatCurrency(details.FRTBe));
    $("#freight_base").text(formatCurrency(details.FRTBe));
    $("#fsc").text(formatCurrency(details.FSCBe));
    $("#fsc").val(details.FSCBe);
    $("#fsc_rates").val(details.FSCRate);
    $("#freight").val(details.FRT);
    $("#freight_base").val(details.FRTBe);
    $("#frt_qty").val(details.FrtQty);
    $("#frt_rates").val(details.FRTRate);
    $("#insurance").val(details.INSBe);
    $("#insurance_rates").val(details.INSRate);
    $("#insurance_qty").val(details.INSQty);
    $("#chgWeightDisp").val($("#totalPackageWeight").text());
    $("#ServiceLevel").val(serviceClass);
    $("#currency").val(details.ChargCurr);

    // If discount is active, reapply it; otherwise, update totals
    if ($("#applyDiscount").is(":checked")) {
        console.log("✅ Discount is active, reapplying discount...");
        applyDiscount();
    } else {
        console.log(
            "✅ No discount active, updating totals with backend values"
        );
        $(".vatTblDisp").text(formatCurrency(details.VATBe));
        $(".subTotalTblDisp").text(formatCurrency(details.SubTotal));
        $(".totalPayableTblDisp").text(formatCurrency(details.Total));
        $(".roundTblDisp").text(formatCurrency(details.RoundOff));
        $(".totalAmntroundTblDisp").text(formatCurrency(details.TotalPayable));

        $("#totalPayable").val(parseFloat(details.TotalPayable).toFixed(2));
        $("#roundAmnt").val(parseFloat(details.RoundOff).toFixed(2));
        $("#vat").val(parseFloat(details.VAT).toFixed(2));
        $("#subTotal").val(parseFloat(details.SubTotal).toFixed(2));
        $("#netAmountPayable").val(parseFloat(details.TotalPayable).toFixed(2));
    }
}
// === GLOBAL VARIABLES ===
let originalSubTotal = 0.0;
let originalVat = 0.0;
let originalTotal = 0.0;
let originalRoundedTotal = 0.0;

// === DISCOUNT SCRIPT ===
$(document).ready(function () {
    // Keep discount section always visible but disable input fields initially
    $("#discountOptions").show();
    $("#discountOptions input").prop("readonly", true);
    $("#discountOptions select").prop("disabled", true);

    // Toggle discount form interactivity
    $("#applyDiscount").on("change", function () {
        const isChecked = $(this).is(":checked");

        // Enable or disable fields inside discount section
        $("#discountOptions input").prop("readonly", !isChecked);
        $("#discountOptions select").prop("disabled", !isChecked);

        if (isChecked) {
            $("#discountType").val("percentage").prop("disabled", false); // Ensure select is enabled
            $("#discountValue").val("").prop("readonly", false); // Ensure input is editable
            $(".discountAmount").text("0.00");
            $("#hiddenDiscountType").val("percentage");
            $("#hiddenDiscountValue").val("0.00");
            $("#discountAmount").val("0.00");
            applyDiscount();
        } else {
            $("#discountType").val("percentage").prop("disabled", true); // Disable select
            $("#discountValue").val("").prop("readonly", true); // Disable input
            $(".discountAmount").text("0.00");
            $("#hiddenDiscountType").val("");
            $("#hiddenDiscountValue").val("0.00");
            $("#discountAmount").val("0.00");
            resetToOriginalValues();
        }
    });

    // Recalculate discount when type/value change
    $("#discountType, #discountValue").on("input change", function () {
        if ($("#applyDiscount").is(":checked")) {
            applyDiscount();
        }
    });
});

function applyDiscount() {
    const discountType = $("#discountType").val();
    const discountValue = parseFloat($("#discountValue").val()) || 0;

    let discountAmount = 0;
    if (originalSubTotal === 0) {
        console.log("⚠️ Original subtotal is 0, setting discount to 0");
        discountAmount = 0;
    } else if (discountType === "percentage") {
        discountAmount = parseFloat(
            ((discountValue / 100) * originalSubTotal).toFixed(2)
        );
    }

    // Ensure discount doesn't exceed original subtotal
    discountAmount = parseFloat(
        Math.min(discountAmount, originalSubTotal).toFixed(2)
    );
    const discountedTotal = parseFloat(
        (originalSubTotal - discountAmount).toFixed(2)
    );
    const vatAmount = originalSubTotal
        ? parseFloat(
              ((originalVat / originalSubTotal) * discountedTotal).toFixed(2)
          )
        : 0;
    const newTotal = parseFloat((discountedTotal + vatAmount).toFixed(2));
    const newRounded = Math.ceil(newTotal); // Always round UP
    const roundDifference = parseFloat((newRounded - newTotal).toFixed(2)); // Show how much was added

    // Update display
    $(".discountAmount").text(formatCurrency(discountAmount));
    $(".discountedTotalTblDisp").text(formatCurrency(discountedTotal));
    $(".vatTblDisp").text(formatCurrency(vatAmount));
    $(".totalPayableTblDisp").text(formatCurrency(newTotal));
    $(".totalAmntroundTblDisp").text(formatCurrency(newRounded));

    // Update hidden inputs
    $("#discountedTotal").val(discountedTotal.toFixed(2));
    $("#vat").val(vatAmount.toFixed(2));
    $("#totalPayable").val(newTotal.toFixed(2));
    $(".roundTblDisp").text(formatCurrency(roundDifference));
    $("#roundAmnt").val(roundDifference.toFixed(2));
    $("#discountAmount").val(discountAmount.toFixed(2));
    $("#hiddenDiscountType").val(discountType);
    $("#hiddenDiscountValue").val(discountValue.toFixed(2));
    $("#netAmountPayable").val(newRounded.toFixed(2));

    console.log("✅ Discount applied before VAT:", {
        discountType,
        discountValue,
        discountAmount,
        originalSubTotal,
        discountedTotal,
        vatAmount,
        newTotal,
        newRounded,
        roundDifference,
    });
}

function resetToOriginalValues() {
    let roundDifference = parseFloat(
        (Math.ceil(originalTotal) - originalTotal).toFixed(2)
    );

    // Prevent showing 1 when originalTotal is already whole
    if (roundDifference >= 1 || roundDifference < 0.01) {
        roundDifference = 0.0;
    }

    $(".subTotalTblDisp").text(formatCurrency(originalSubTotal));
    $(".discountedTotalTblDisp").text(formatCurrency(originalSubTotal));
    $(".vatTblDisp").text(formatCurrency(originalVat));
    $(".totalPayableTblDisp").text(formatCurrency(originalTotal));
    $(".totalAmntroundTblDisp").text(formatCurrency(originalRoundedTotal));
    $(".discountAmount").text("0.00");

    $("#subTotal").val(originalSubTotal.toFixed(2));
    $("#discountedTotal").val(originalSubTotal.toFixed(2));
    $("#vat").val(originalVat.toFixed(2));
    $("#totalPayable").val(originalTotal.toFixed(2));
    $("#roundAmnt").val(roundDifference.toFixed(2));
    $(".roundTblDisp").text(formatCurrency(roundDifference));
    $("#discountAmount").val("0.00");
    $("#hiddenDiscountType").val("");
    $("#hiddenDiscountValue").val("0.00");
    $("#netAmountPayable").val(originalRoundedTotal.toFixed(2));

    console.log("🔁 Reset to original values:", {
        originalSubTotal,
        originalVat,
        originalTotal,
        originalRoundedTotal,
        roundDifference,
    });
}

// === Helper ===
function formatCurrency(value) {
    return parseFloat(value || 0).toLocaleString("en-US", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}

/* Initialize the showStep event*/
$("#smartwizard").on(
    "showStep",
    function (e, anchorObject, stepIndex, stepDirection) {
        /* hide the loader*/
        $("#smartwizard").smartWizard("loader", "hide");
        $(".overlay").hide();
    }
);

document
    .getElementById("shipFromCountryOrTerritory")
    .addEventListener("change", function () {
        const selectedOption = this.options[this.selectedIndex];

        // Get id and code attributes from the selected option
        const countryId = selectedOption.getAttribute("id");
        const countryCode = selectedOption.getAttribute("code");

        // Set hidden inputs with the selected option's values
        document.getElementById("shipFromCountryId").value = countryId;
        document.getElementById("shipFromCountryCode").value = countryCode;
    });

/*Validate step one*/
// function validateStepOne(step = null) {
//     /*Variable declaration*/
//     let validation = true;
//     let shipFromNameVal = $("#shipFromName");
//     let shipFromAccountNo = $("#shippersAccountNumberID");
//     let shippersAccountNumber = $("#shippersAccountNumber");
//     let shipFromAddressLineOneVal = $("#shipFromAddressLineOne");
//     /* let shipFromCountryOrTerritoryVal = $('#shipFromCountryOrTerritory option:selected');*/
//     let shipFromCityVal = $("#shipFromCity");
//     let shipFromProvinceStateVal = $("#shipFromProvinceState");
//     let shipFromPostalZipCodeVal = $("#shipFromPostalZipCode");
//     let shipFromPhoneNumberVal = $("#shipFromPhoneNumber");
//     let shipFromEmailVal = $("#shipFromEmail");

//     /*Ship from country or territory validation
//         if ($('#shipFromCountryOrTerritory option:selected').val().length <= 0) {
//             validation = false;
//             $('#shipFromCountryOrTerritory').addClass('is-invalid');
//             /*$('#msg_ship_from_country_territory').text('This Field is Required.');
//         } else {
//             /*validation = true;*
//             $('#shipFromCountryOrTerritory').removeClass('is-invalid');
//             /*$('#msg_ship_from_country_territory').text('');*
//         }*/

//     /*Validate Email*/

//     if (shipFromEmailVal.val() != "" || shipFromEmailVal.val() != undefined) {
//         if (!validateEmail(shipFromEmailVal.val())) {
//             validation = false;
//             $("#shipFromEmail").addClass("is-invalid");
//         } else {
//             $("#shipFromEmail").removeClass("is-invalid");
//         }
//     }
//     if (shipFromEmailVal.val() == "" || shipFromEmailVal.val() == undefined) {
//         validation = false;
//         $("#shipFromEmail").addClass("is-invalid");
//     } else {
//         $("#shipFromEmail").removeClass("is-invalid");
//     }

//     /*/*Ship FromName validation*/
//     if (shipFromNameVal.val() == "") {
//         validation = false;
//         shipFromNameVal.addClass("is-invalid");
//         /*$('#msg_ship_from_name').text('This Field is Required.');*/
//     } else {
//         /*validation = true;*/
//         shipFromNameVal.removeClass("is-invalid");
//         /*$('#msg_ship_from_name').text('');*/
//     }

//     if (shipFromAccountNo.val() == "") {
//         validation = false;
//         shippersAccountNumber.addClass("is-invalid");
//     } else {
//         shippersAccountNumber.removeClass("is-invalid");
//     }

//     /*Ship from AddressLine1 validation*/
//     if (shipFromAddressLineOneVal.val() == "") {
//         validation = false;
//         shipFromAddressLineOneVal.addClass("is-invalid");
//         /*$('#msg_ship_from_address_line_one').text('This Field is Required.');*/
//     } else {
//         if (shipFromAddressLineOneVal.val().length > 35) {
//             validation = false;
//             shipFromAddressLineOneVal.addClass("is-invalid");
//             notice(
//                 "Alert",
//                 "Ship From Address Should not be more than 35 characters.",
//                 "warning"
//             );
//         }
//         shipFromAddressLineOneVal.removeClass("is-invalid");
//         /*validation = true;
//             $('#msg_ship_from_address_line_one').text('');*/
//     }

//     /*Ship from city validation*/
//     if (shipFromCityVal.val() == "") {
//         validation = false;
//         shipFromCityVal.addClass("is-invalid");
//         /*$('#msg_ship_from_city').text('This Field is Required.');*/
//     } else {
//         /*validation = true;*/
//         shipFromCityVal.removeClass("is-invalid");
//         /*$('#msg_ship_from_city').text('');*/
//     }
//     /*Ship from province/state validation*/
//     let attr = shipFromProvinceStateVal.attr("required");
//     if (
//         (shipFromProvinceStateVal.val() == "" ||
//             shipFromProvinceStateVal.val() == null) &&
//         typeof attr !== "undefined" &&
//         attr !== false
//     ) {
//         validation = false;
//         shipFromProvinceStateVal.addClass("is-invalid");
//         /* $('#msg_ship_from_state_province').text('This Field is Required.');*/
//     } else {
//         /*validation = true;*/
//         shipFromProvinceStateVal.removeClass("is-invalid");
//         /*$('#msg_ship_from_state_province').text('');*/
//     }

//     /*Ship from postal or state code validation*/
//     let attrCode = shipFromPostalZipCodeVal.attr("required");
//     if (
//         shipFromPostalZipCodeVal.val() == "" &&
//         typeof attrCode !== "undefined" &&
//         attrCode !== false
//     ) {
//         validation = false;
//         shipFromPostalZipCodeVal.addClass("is-invalid");
//         /*$('#msg_ship_from_postal_code').text('This Field is Required.');*/
//     } else {
//         shipFromPostalZipCodeVal.removeClass("is-invalid");
//         /*validation = true;*/
//         /*$('#msg_ship_from_postal_code').text('');*/
//     }
//     /*Ship from phoneno validation*/
//     if (shipFromPhoneNumberVal.val() == "") {
//         validation = false;
//         shipFromPhoneNumberVal.addClass("is-invalid");
//         /* $('#msg_ship_from_phone').text('This Field is Required.');*/
//         /*Clear phone no on payment model*/
//         $("#phoneNo").val();
//     } else {
//         shipFromPhoneNumberVal.removeClass("is-invalid");
//         /*validation = true;*/
//         /*$('#msg_ship_from_phone').text('');*/
//         /*Append phone no to the payment model*/
//         $("#phoneNo").val(shipFromPhoneNumberVal.val());
//     }

//     return validation;
// }

function validateStepOne(step = null, isEditMode = false) {
    let validation = true;
    let shipFromNameVal = $("#shipFromName");
    let shipFromAccountNo = $("#shippersAccountNumberID");
    let shippersAccountNumber = $("#shippersAccountNumber");
    let shipFromAddressLineOneVal = $("#shipFromAddressLineOne");
    let shipFromCityVal = $("#shipFromCity");
    let shipFromProvinceStateVal = $("#shipFromProvinceState");
    let shipFromPostalZipCodeVal = $("#shipFromPostalZipCode");
    let shipFromPhoneNumberVal = $("#shipFromPhoneNumber");
    let shipFromEmailVal = $("#shipFromEmail");
    let shipFromPOL = $("#shipFromPOL");

    console.group("Step One Validation");

    /* Validate Email */
    if (shipFromEmailVal.val() != "" || shipFromEmailVal.val() != undefined) {
        if (!validateEmail(shipFromEmailVal.val())) {
            validation = false;
            $("#shipFromEmail").addClass("is-invalid");
            console.warn("Invalid Email:", shipFromEmailVal.val());
        } else {
            $("#shipFromEmail").removeClass("is-invalid");
            console.log("Valid Email:", shipFromEmailVal.val());
        }
    }
    if (shipFromEmailVal.val() == "" || shipFromEmailVal.val() == undefined) {
        validation = false;
        $("#shipFromEmail").addClass("is-invalid");
        console.warn("Email is required but missing");
    } else {
        $("#shipFromEmail").removeClass("is-invalid");
    }

    /* Ship From Name validation */
    if (shipFromNameVal.val() == "") {
        validation = false;
        shipFromNameVal.addClass("is-invalid");
        console.warn("Ship From Name is required");
    } else {
        shipFromNameVal.removeClass("is-invalid");
        console.log("Ship From Name:", shipFromNameVal.val());
    }

    //Validate POL
    if (shipFromPOL.val() == "") {
        validation = false;
        shipFromPOL.addClass("is-invalid");
        console.warn("POL is required");
    } else {
        shipFromPOL.removeClass("is-invalid");
        console.log("POL:", shipFromPOL.val());
    }

    /* Skip validation for shipFromAccountNo in edit mode */
    if (!isEditMode) {
        if (shipFromAccountNo.val() == "") {
            validation = false;
            shippersAccountNumber.addClass("is-invalid");
            console.warn("Shipper Account Number is required");
        } else {
            shippersAccountNumber.removeClass("is-invalid");
            console.log("Shipper Account Number:", shipFromAccountNo.val());
        }
    }

    /* Ship from AddressLine1 validation */
    if (shipFromAddressLineOneVal.val() == "") {
        validation = false;
        shipFromAddressLineOneVal.addClass("is-invalid");
        console.warn("Ship From Address is required");
    } else {
        if (shipFromAddressLineOneVal.val().length > 35) {
            validation = false;
            shipFromAddressLineOneVal.addClass("is-invalid");
            notice(
                "Alert",
                "Ship From Address Should not be more than 35 characters.",
                "warning"
            );
            console.error("Ship From Address exceeds 35 characters");
        } else {
            shipFromAddressLineOneVal.removeClass("is-invalid");
            console.log("Ship From Address:", shipFromAddressLineOneVal.val());
        }
    }

    /* Ship from city validation */
    if (shipFromCityVal.val() == "") {
        validation = false;
        shipFromCityVal.addClass("is-invalid");
        console.warn("City is required");
    } else {
        shipFromCityVal.removeClass("is-invalid");
        console.log("City:", shipFromCityVal.val());
    }

    /* Ship from province/state validation */
    let attr = shipFromProvinceStateVal.attr("required");
    if (
        (shipFromProvinceStateVal.val() == "" ||
            shipFromProvinceStateVal.val() == null) &&
        typeof attr !== "undefined" &&
        attr !== false
    ) {
        validation = false;
        shipFromProvinceStateVal.addClass("is-invalid");
        console.warn("Province/State is required");
    } else {
        shipFromProvinceStateVal.removeClass("is-invalid");
        console.log("Province/State:", shipFromProvinceStateVal.val());
    }

    /* Ship from postal or state code validation */
    let attrCode = shipFromPostalZipCodeVal.attr("required");
    if (
        shipFromPostalZipCodeVal.val() == "" &&
        typeof attrCode !== "undefined" &&
        attrCode !== false
    ) {
        validation = false;
        shipFromPostalZipCodeVal.addClass("is-invalid");
        console.warn("Postal/Zip Code is required");
    } else {
        shipFromPostalZipCodeVal.removeClass("is-invalid");
        console.log("Postal/Zip Code:", shipFromPostalZipCodeVal.val());
    }

    /* Ship from phone number validation */
    if (shipFromPhoneNumberVal.val() == "") {
        validation = false;
        shipFromPhoneNumberVal.addClass("is-invalid");
        console.warn("Phone number is required");
    } else {
        shipFromPhoneNumberVal.removeClass("is-invalid");
        $("#phoneNo").val(shipFromPhoneNumberVal.val());
        console.log("Phone Number:", shipFromPhoneNumberVal.val());
    }

    console.info("Final Validation Result:", validation);
    console.groupEnd();

    return validation;
}


function notice(title, message, type) {
    return swal({
        title: title || "Alert",
        text: message || "Something Isn't Right",
        icon: type || "warning",
        dangerMode: type == "warning" ? true : false,
    });
}

// Initialize autocomplete for #shipFromPOL
$("#shipFromPOL").autocomplete({
    source: function (request, response) {
        // Dynamically get the latest shipFromCountryCode value each time a request is made
        const shipFromCountryCode = $("#shipFromCountryCode").val();

        // Perform AJAX request
        $.ajax({
            url: "/get-pol-pod/air",
            dataType: "json",
            data: {
                query: request.term,
                includeCountry: 1,
                includeCode: shipFromCountryCode, // Pass the dynamically retrieved country code
            },
            success: function (data) {
                response(data); // Populate autocomplete suggestions
            },
            error: function (xhr, status, error) {
                console.error(error);
            },
        });
    },
    minLength: 1, // Minimum input length before triggering the request
    select: function (event, ui) {
        // console.log("Selected Location:", ui.item); // Handle the selected item

        // Set hidden input values based on the selected item
        $("#shipFromPOLCode").val(ui.item.code);
        $("#shipFromPOLId").val(ui.item.id);
    },
});

//Currrency input Initialization
$("#currency-input").autocomplete({
    source: function (request, response) {
        $.ajax({
            url: "/currency-autocomplete",
            type: "GET",
            data: { filter: request.term },
            success: function (data) {
                response(data); // Pass the data array to the autocomplete response
            },
            error: function () {
                console.log("Error fetching data.");
            },
        });
    },
    minLength: 1, // Minimum characters before search
    select: function (event, ui) {
        // Handle selection of a suggestion if needed
        console.log("Selected: " + ui.item.label);
        $("#declaredValueForCarriageCurr").val(ui.item.value);
    },
});
// Initialize visible input with hidden value
const initialValue = $("#declaredValueForCarriageCurr").val();
$("#currency-input").val(initialValue);

/* Validate step two */
// function validateStepTwo(step = null) {
//     console.log("Step Two Validation started...");

//     // Always return true (validation bypassed)
//     let validation = true;

//     // --- Original validation code kept for reference ---

//     let shipToNameVal = $("#shipToName");
//     let shipToAddressLineOneVal = $("#shipToAddressLineOne");
//     let shipToCityVal = $("#shipToCity");
//     let shipToProvinceStateVal = $("#shipToProvinceState");
//     let shipToPostalZipCodeVal = $("#shipToPostalZipCode");
//     let shipToPhoneNumberVal = $("#shipToPhoneNumber");
//     let shipToPOD = $("#shipToPOD");
//     let shipToEmailVal = $("#shipToEmail");

//     // Validate Email
//     if (shipToEmailVal.val() != "" || shipToEmailVal.val() != undefined) {
//         if (!validateEmail(shipToEmailVal.val())) {
//             validation = false;
//             $("#shipToEmail").addClass("is-invalid");
//         } else {
//             $("#shipToEmail").removeClass("is-invalid");
//         }
//     }

//     // Ship To Name validation
//     if (shipToNameVal.val() == "") {
//         validation = false;
//         shipToNameVal.addClass("is-invalid");
//     } else {
//         shipToNameVal.removeClass("is-invalid");
//     }

//     // Validate POD
//     if (shipToPOD.val() == "") {
//         validation = false;
//         shipToPOD.addClass("is-invalid");
//     } else {
//         shipToPOD.removeClass("is-invalid");
//     }

//     // Ship To AddressLine1 validation
//     if (shipToAddressLineOneVal.val() == "") {
//         validation = false;
//         shipToAddressLineOneVal.addClass("is-invalid");
//     } else {
//         shipToAddressLineOneVal.removeClass("is-invalid");
//         if (shipToAddressLineOneVal.val().length > 35) {
//             validation = false;
//             shipToAddressLineOneVal.addClass("is-invalid");
//             notice(
//                 "Alert",
//                 "Ship To Address Should not be more than 35 characters.",
//                 "warning"
//             );
//         }
//     }

//     // Ship To country or territory validation
//     if (
//         $("#shipToCountryOrTerritory option:selected").val().length == 0 ||
//         $("#shipToCountryOrTerritory option:selected").val().length == ""
//     ) {
//         validation = false;
//         $("#shipToCountryOrTerritory").addClass("is-invalid");
//     } else {
//         $("#shipToCountryOrTerritory").removeClass("is-invalid");
//     }

//     // Ship To city validation
//     if (shipToCityVal.val() == "") {
//         validation = false;
//         shipToCityVal.addClass("is-invalid");
//     } else {
//         shipToCityVal.removeClass("is-invalid");
//     }

//     // Ship To province/state validation
//     let attr = shipToProvinceStateVal.attr("required");
//     if (
//         (shipToProvinceStateVal.val() == "" ||
//             shipToProvinceStateVal.val() == null) &&
//         typeof attr !== "undefined" &&
//         attr !== false
//     ) {
//         validation = false;
//         shipToProvinceStateVal.addClass("is-invalid");
//     } else {
//         shipToProvinceStateVal.removeClass("is-invalid");
//     }

//     // Ship To postal or state code validation
//     let attrCode = shipToPostalZipCodeVal.attr("required");
//     if (
//         shipToPostalZipCodeVal.val() == "" &&
//         typeof attr !== "undefined" &&
//         attrCode !== false
//     ) {
//         validation = false;
//         shipToPostalZipCodeVal.addClass("is-invalid");
//     } else {
//         shipToPostalZipCodeVal.removeClass("is-invalid");
//     }

//     // Ship to phone no validation
//     if (shipToPhoneNumberVal.val() == "") {
//         validation = false;
//         shipToPhoneNumberVal.addClass("is-invalid");
//     } else {
//         shipToPhoneNumberVal.removeClass("is-invalid");
//     }

//     console.log("Step Two Validation completed. Result: " + validation);
//     return validation;
// }

function validateStepTwo(step = null) {
    console.log("validate-shipment.js:2715 Step Two Validation started...");

    let validation = true;

    // Existing fields
    let shipToNameVal = $("#shipToName");
    let shipToAddressLineOneVal = $("#shipToAddressLineOne");
    let shipToCityVal = $("#shipToCity");
    let shipToProvinceStateVal = $("#shipToProvinceState");
    let shipToPostalZipCodeVal = $("#shipToPostalZipCode");
    let shipToPhoneNumberVal = $("#shipToPhoneNumber");
    let shipToPOD = $("#shipToPOD");
    let shipToEmailVal = $("#shipToEmail");
    let receiversAccountNumberVal = $("#receiversAccountNumber");
    let receiversAccountError = $("#msg_receivers_account_number");

    // Receiver's Account Number
    if (receiversAccountNumberVal.val().trim() !== "") {
        let isValidAccount = false;
        $.ajax({
            url: '/validate-receiver-account',
            type: 'POST',
            async: false,
            data: {
                query: receiversAccountNumberVal.val().trim()
            },
            success: function (response) {
                isValidAccount = response.valid;
            },
            error: function (xhr) {
                console.error('AJAX error:', xhr.status, xhr.responseText);
                receiversAccountError.text("Error validating account number.");
                isValidAccount = false;
            }
        });

        if (!isValidAccount) {
            validation = false;
            receiversAccountNumberVal.addClass("is-invalid");
            receiversAccountError.text("Invalid");
        } else {
            receiversAccountNumberVal.removeClass("is-invalid");
            receiversAccountError.text("");
        }
        console.log("Receiver Account Number:", receiversAccountNumberVal.val(), "Valid:", isValidAccount);
    } else {
        console.log("Receiver Account Number: (empty)");
        receiversAccountNumberVal.removeClass("is-invalid");
        receiversAccountError.text("");
    }

    // Email
    if (shipToEmailVal.val() != "" && shipToEmailVal.val() != undefined) {
        if (!validateEmail(shipToEmailVal.val())) {
            validation = false;
            $("#shipToEmail").addClass("is-invalid");
            console.log("Invalid Email:", shipToEmailVal.val());
        } else {
            $("#shipToEmail").removeClass("is-invalid");
            console.log("Valid Email:", shipToEmailVal.val());
        }
    }

    // Ship To Name
    console.log("Ship To Name:", shipToNameVal.val());
    if (shipToNameVal.val() == "") {
        validation = false;
        shipToNameVal.addClass("is-invalid");
    } else {
        shipToNameVal.removeClass("is-invalid");
    }

    // POD
    // console.log("POD:", shipToPOD.val());
    // if (shipToPOD.val() == "") {
    //     validation = false;
    //     shipToPOD.addClass("is-invalid");
    // } else {
    //     shipToPOD.removeClass("is-invalid");
    // }

    // Address Line 1
    console.log("Ship To Address:", shipToAddressLineOneVal.val());
    if (shipToAddressLineOneVal.val() == "") {
        validation = false;
        shipToAddressLineOneVal.addClass("is-invalid");
    } else {
        shipToAddressLineOneVal.removeClass("is-invalid");
        if (shipToAddressLineOneVal.val().length > 35) {
            validation = false;
            shipToAddressLineOneVal.addClass("is-invalid");
            notice(
                "Alert",
                "Ship To Address Should not be more than 35 characters.",
                "warning"
            );
        }
    }

    // Country
    let countryVal = $("#shipToCountryOrTerritory option:selected").val();
    console.log("Ship To Country:", countryVal);
    if (countryVal.length == 0 || countryVal == "") {
        validation = false;
        $("#shipToCountryOrTerritory").addClass("is-invalid");
    } else {
        $("#shipToCountryOrTerritory").removeClass("is-invalid");
    }

    // City
    console.log("Ship To City:", shipToCityVal.val());
    if (shipToCityVal.val() == "") {
        validation = false;
        shipToCityVal.addClass("is-invalid");
    } else {
        shipToCityVal.removeClass("is-invalid");
    }

    // Province/State
    console.log("Province/State:", shipToProvinceStateVal.val());
    let attr = shipToProvinceStateVal.attr("required");
    if (
        (shipToProvinceStateVal.val() == "" ||
            shipToProvinceStateVal.val() == null) &&
        typeof attr !== "undefined" &&
        attr !== false
    ) {
        validation = false;
        shipToProvinceStateVal.addClass("is-invalid");
    } else {
        shipToProvinceStateVal.removeClass("is-invalid");
    }

    // Postal/Zip Code
    console.log("Postal/Zip Code:", shipToPostalZipCodeVal.val());
    let attrCode = shipToPostalZipCodeVal.attr("required");
    if (
        shipToPostalZipCodeVal.val() == "" &&
        typeof attr !== "undefined" &&
        attrCode !== false
    ) {
        validation = false;
        shipToPostalZipCodeVal.addClass("is-invalid");
    } else {
        shipToPostalZipCodeVal.removeClass("is-invalid");
    }

    // Phone Number
    console.log("Phone Number:", shipToPhoneNumberVal.val());
    if (shipToPhoneNumberVal.val() == "") {
        validation = false;
        shipToPhoneNumberVal.addClass("is-invalid");
    } else {
        shipToPhoneNumberVal.removeClass("is-invalid");
    }

    console.log("validate-shipment.js:2861 Step Two Validation completed. Result:", validation);
    return validation;
}



/* Validate step two */
//  function validateStepTwo(step = null) {
//      return true;
//  }


/*validate step three*/
function validateStepThree(step = null) {
    let validation = true;

    let packageTypeVal = $("#packageType option:selected"); // 02 -> my packaging | 01 - letter
    let packageWeightVal = $("#packageWeight");
    let packageQuantitytVal = $("#packageQuantity");
    let declaredValueForCarriageVal = $("#declaredValueForCarriage");
    let descriptionOfGoods = $("#descriptonOfGoods");

    let packageLength = $("#packageLength");
    let packageWidth = $("#packageWidth");
    let packageHeight = $("#packageHeight");
    let hsCode = $("#hsCode");
    let serviceClass = $("#serviceClassToggle");

    /* package quantity */
    if (packageTypeVal.val().length == 0 || packageTypeVal.val() == "") {
        validation = false;
        $("#packageType").addClass("is-invalid");
        /*$('#msg_package_type').text('This Field is Required.');*/
    } else {
        $("#packageType").removeClass("is-invalid");
        /*$('#msg_package_type').text('');*/
    }

    /* package length */
    if (packageHeight.val() <= 0 && packageTypeVal == "02") {
        validation = false;
        packageHeight.addClass("is-invalid");
        /*$('#msg_package_type').text( p -,mkio9
                "}}}"'This Field is Required.');*/
    } else {
        packageHeight.removeClass("is-invalid");
        /*$('#msg_package_type').text('');*/
    }
    /* package width */
    if (packageWidth.val() <= 0 && packageTypeVal == "02") {
        validation = false;
        packageWidth.addClass("is-invalid");
        /*$('#msg_package_type').text('This Field is Required.');*/
    } else {
        packageWidth.removeClass("is-invalid");
        /*$('#msg_package_type').text('');*/
    }
    /* package length */
    if (packageLength.val() <= 0 && packageTypeVal == "02") {
        validation = false;
        packageLength.addClass("is-invalid");
        /*$('#msg_package_type').text('This Field is Required.');*/
    } else {
        packageLength.removeClass("is-invalid");
        /*$('#msg_package_type').text('');*/
    }

    /* package quantity */
    if (packageQuantitytVal.val().length == 0) {
        validation = false;
        packageQuantitytVal.addClass("is-invalid");
        /*$('#msg_package_type').text('This Field is Required.');*/
    } else {
        packageQuantitytVal.removeClass("is-invalid");
        /*$('#msg_package_type').text('');*/
    }
    /*console.log(totalChargeableWeight)*/
    /* package weight */
    if (
        packageWeightVal.val().length <= 0 &&
        packageTypeVal == "02" &&
        totalChargeableWeight < 0
    ) {
        validation = false;
        packageWeightVal.addClass("is-invalid");
        /*$('#msg_package_type').text('This Field is Required.');*/
    } else {
        packageWeightVal.removeClass("is-invalid");
        /*$('#msg_package_type').text('');*/
    }
    /*console.log('goods desc', descriptionOfGoods.val().length);
         description of goods validation*/
    if (descriptionOfGoods.val().length == 0) {
        validation = false;
        descriptionOfGoods.addClass("is-invalid");
        /*$('#msg_package_type').text('This Field is Required.');*/
    } else {
        descriptionOfGoods.removeClass("is-invalid");
        /*$('#msg_package_type').text('');*/
    }
    /*Ship packageType validation*/
    if (packageTypeVal.val().length == 0) {
        validation = false;
        packageTypeVal.addClass("is-invalid");
        /*$('#msg_package_type').text('This Field is Required.');*/
    } else {
        packageTypeVal.removeClass("is-invalid");
        /*$('#msg_package_type').text('');*/
    }
    return validation;
}
/**/
function validateEmail(inputEmail) {
    if (inputEmail.length != 0) {
        const emailRegexp = new RegExp(
            /^[a-zA-Z0-9][\-_\.\+\!\#\$\%\&\'\*\/\=\?\^\`\{\|]{0,1}([a-zA-Z0-9][\-_\.\+\!\#\$\%\&\'\*\/\=\?\^\`\{\|]{0,1})*[a-zA-Z0-9]@[a-zA-Z0-9][-\.]{0,1}([a-zA-Z][-\.]{0,1})*[a-zA-Z0-9]\.[a-zA-Z0-9]{1,}([\.\-]{0,1}[a-zA-Z]){0,}[a-zA-Z0-9]{0,}$/i
        );

        return emailRegexp.test(inputEmail);
    }
    return true;
}

/*Calculate Volumetric Weight*/
let pkg_weight = 0;
let pkg_qty = 0;
let uomWeight = $("#uomWeight option:selected").val() ?? "KG";
$("#uomWeight").on("change", function () {
    uomWeight = $(this).val();
});

function volumetricWeight(l, w, h) {
    /* console.log('l '+l+' w '+w+' h '+h)
         chargeale weight */
    pkg_weight = $("#packageWeight").val();
    /*pkg_qty = $('#packageQuantity').val();*/

    let vw = (l * w * h) / 5000;
    let chargeable_weight = "";

    if (pkg_weight > vw) {
        chargeable_weight = pkg_weight;
    } else {
        chargeable_weight = vw;
    }

    $("#chargeableWeight").val(chargeable_weight);
    $("#chgWeightDisp").val(chargeable_weight);
    $("#volumetricWeight").val(parseFloat(vw).toFixed(3));
    /*$('#chgWeightTblDisp').text(chargeable_weight + ' ' + uomWeight);
        console.log('vw '+vw);*/
    return true;
}

function packageVolumetricWeight(L, W, H) {
    return (perseFloat(L) * perseFloat(W) * perseFloat(H)) / 5000;
}

$("#chgWeightDisp").val($("#totalPackageWeight").text());
$("#chgWeightTblDisp").text(
    $("#totalChargeableWeight").text() + " " + uomWeight
);

/*Get UOM */
let uom = $("#uomDimension option:selected").val();
$("#uomDimension").on("change", function () {
    upm = $(this).val();
});

/*Get length*/
let length = $("#packageLength").val();
$("#packageLength").on("change", function () {
    length = $(this).val();
    if (length > 274) {
        swal({
            title: "Alert !!",
            text: "Package Length cannot be more than 274 CM",
            icon: "warning",
            dangerMode: true,
        });
        $(this).val(274);
    }
    volumetricWeight(height, width, length);
});

/*Get width*/
let width = $("#packageWidth").val();
$("#packageWidth").on("change", function () {
    width = $(this).val();
    volumetricWeight(height, width, length);
});

/*Get height*/
let height = $("#packageHeight").val();
$("#packageHeight").on("change", function () {
    height = $(this).val();
    volumetricWeight(height, width, length);
});

/*recalculate on package weight change*/
$("#packageWeight").on("change", function () {
    pkg_weight = $(this).val();
    /*if (pkg_weight > 70) {
            swal({
                title: "Alert !!",
                text: "Package Weight Cannot be more than 70KGs",
                icon: "warning",
                dangerMode: true
            });
            $(this).val(0.0);
        }*/
    /* if selected express envelope and weight is greater than 5 alert*/
    let pkgType = $("#packageType option:selected").val();

    if (pkgType == "01" && pkg_weight > 5) {
        swal({
            title: "Alert !!",
            text: "Consider Changing the Package Type.",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((changePackageType) => {
            if (changePackageType) {
                /**Change the package type*/
                $("#packageType").val("02").trigger("change");
                $("#packageWeight").val(pkg_weight).change();
                $("#chgWeightTblDisp").text(pkg_weight + " KG");
            } else {
                /**Revert the changes
                    $('#packageWeight').val('0.50');
                    $('#chgWeightTblDisp').text('0.5 KG');*/
            }
        });
    }
    if (pkgType == "01" && packages.length != 0) {
        swal({
            title: "Alert",
            icon: "warning",
            text: "Consider Editing the Current Package",
        });
        return false;
    }
    volumetricWeight(height, width, length);
});

/* Initialize the step Content event*/
$("#smartwizard").on(
    "stepContent",
    function (e, anchorObject, stepIndex, stepDirection) {}
);
/* console.log($('#shipFromCountryOrTerritory option:selected').prop('code'));*/

/*$('#shipFromCountryCode').val($('#shipFromCountryOrTerritory option:selected').attr('code'));
    $('#shipFromCountryId').val($('#shipFromCountryOrTerritory option:selected').attr('id'));*/

/*Init country codes for required states and or provinces*/
let requiredStateProvinceArray = ["CA", "US", "IN"];
/* let shipFromCountryCode = $('#shipFromCountryOrTerritory option:selected').attr('code');*/
/*ShipFrom Country on Change event*
    $('#shipFromCountryOrTerritory').on('change', function () {
        shipFromCountryCode = $('#shipFromCountryOrTerritory option:selected').attr('code');
        let id = $('#shipFromCountryOrTerritory option:selected').attr('id');
        /*Update code and id value*
        $('#shipFromCountryCode').val(shipFromCountryCode);
        $('#shipFromCountryId').val(id);
        /*Clear the province and postal Code*
        $('#shipFromProvinceState').val('');
        $('#shipFromProvinceStateID').val('');
        $('#shipFromPostalZipCode').val('');

        if (jQuery.inArray(shipFromCountryCode, requiredStateProvinceArray) >= 0) {
            /*show the required asteric on province/Status*
            toggleStateProvince($('#shipFromProvinceStateRequired'), $('#shipFromProvinceState'));
            toggleStateProvince($('#shipFromPostalZipCodeRequired'), $('#shipFromPostalZipCode'));
        } else {
            $('#shipFromProvinceStateRequired').addClass('d-none');
            $('#shipFromPostalZipCodeRequired').addClass('d-none');
            $('#shipFromProvinceState').removeAttr('required');
            $('#shipFromPostalZipCode').removeAttr('required');
        }
    });*/

/*ShipTo Country on Change event*/
$("#destinationCountryTblDisp").text(
    $("#shipToCountryOrTerritory option:selected").text()
);

/*find ship from cities in that county (CA, IN, US) and procinces*
    $("#shipFromProvinceState").autocomplete({
        source: function (request, response) {
            return $.get("/get-province-state", {
                'country_code': shipFromCountryCode,
                'query': request.term,
                "_token": "{{ csrf_token() }}",
            }, function (data) {
                response(data);
            });
        },
        select: function (event, ui) {
            /* Set selection
            console.log(ui.item.label == null);*
            $('#shipFromProvinceState').val(ui.item.label); /* display the selected text*
            $('#shipFromProvinceStateID').val(ui.item.value);
            $('#shipFromProvinceStateCode').val(ui.item.code);
            return false;
        },
        focus: function (event, ui) {
            $('#shipFromProvinceState').val(ui.item.label); /* display the selected text*
            $('#shipFromProvinceStateID').val(ui.item.value);
            $('#shipFromProvinceStateCode').val(ui.item.code);
            return false;
        },
    });*/

/*find ship to cities in that county (CA, IN, US) and procinces*/
$("#shipToProvinceState").autocomplete({
    source: function (request, response) {
        return $.get(
            "/get-province-state",
            {
                country_code: shipToCountryCode,
                query: request.term,
                _token: "{{ csrf_token() }}",
            },
            function (data) {
                response(data);
            }
        );
    },
    select: function (event, ui) {
        /* Set selection*/
        $("#shipToProvinceState").val(
            ui.item.label
        ); /* display the selected text*/
        $("#shipToProvinceStateID").val(ui.item.value);
        $("#shipToProvinceStateCode").val(ui.item.code);
        return false;
    },
    focus: function (event, ui) {
        $("#shipToProvinceState").val(
            ui.item.label
        ); /* display the selected text*/
        $("#shipToProvinceStateID").val(ui.item.value);
        $("#shipToProvinceStateCode").val(ui.item.code);
        return false;
    },
});

$("#shipToPOD").autocomplete({
    source: function (request, response) {
        // Dynamically get the latest shipToCountryCode value each time a request is made
        const shipToCountryCode = $("#shipToCountryCode").val();

        $.ajax({
            url: "/get-pol-pod/air",
            dataType: "json",
            data: {
                query: request.term,
                includeCountry: 1,
                includeCode: shipToCountryCode,
            },
            success: function (data) {
                response(data);
            },
            error: function (xhr, status, error) {
                console.error("AJAX error:", error);
            },
        });
    },
    minLength: 1, // Minimum input length before triggering the request
    select: function (event, ui) {
        // Set hidden input values based on the selected item
        $("#shipToPODCode").val(ui.item.code);
        $("#shipToPODId").val(ui.item.id);
    },
});

/*  $("#shipToCity").autocomplete({
         minLength: 2,
         source: function (request, response) {
             return $.get("/aramex/cities", {
                 'country_code': shipToCountryCode,
                 "_token": "{{ csrf_token() }}",
             }, function (data) {
                 response(data);
             });
         },
         select: function (event, ui) {

             $('#shipToCity').val(ui.item.value); display the selected text*
             $('#shipFromProvinceStateID').val(ui.item.value);
             $('#shipFromProvinceStateCode').val(ui.item.code);*
             return false;
         },
         focus: function (event, ui) {
             /*$('#shipFromProvinceState').val(ui.item.label); /* display the selected text*
             $('#shipFromProvinceStateID').val(ui.item.value);
             $('#shipFromProvinceStateCode').val(ui.item.code);
             return false;
     },
     });*/

/*validateprovince and city*/
function toggleStateProvince(element, input) {
    if (element.hasClass("d-none")) {
        element.removeClass("d-none");
        input.attr("required", true);
    }
}

/*Strictly number input*/
let regExp = new RegExp("[a-zA-Z]");
let inputVal = "";
$(".number_input").on("keydown keyup", function (e) {
    let value = $(this).val();
    /* Do not allow alphabets to be entered.*/
    if (regExp.test(value)) {
        $(this).val(inputVal);
    } else {
        inputVal = value;
    }
});

/* Reset Button Event*/
$("#reset-btn").on("click", function () {
    /*play();*/
    swal({
        title: "Are you sure ??",
        text: "Resetting this form will clear all the data",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((willDelete) => {
        if (willDelete) {
            $("#smartwizard").smartWizard("reset");
            $(".submit").hide();
            $("#shipment")[0].reset();
        } else {
        }
    });
});

/*Form Submission*/
$("#form-errors").hide();

// if the user account type is accountcustomer then dynamically autocomplete
// if (window.user_account_type == "CUSTOMER") {
//     $("#shippersAccountNumber").trigger("change");
//     populateShipper($("#shippersAccountNumber").val());
//     /*console.log('change triggered'); */
// } else {
//     populateShipper($("#shippersAccountNumber").val());
// }

function populateShipper(params) {
    // console.log(params);
    $.ajax({
        url: "/getShipper",
        data: {
            query: params,
            _token: "{{ csrf_token() }}",
        },
        dataType: "json",
        type: "get",
        success: function (res) {
            let response = res[0];

            if (response != undefined) {
                /*$('#shippersAccountNumber').val(response.Code);*/
                $("#shipFromName").val(response.Name);
                $("#shippersAccountNumberID").val(response.Id);
                $("#shipFromAddressLineOne").val(response.Address_Line1);
                $("#shipFromAddressLineTwo").val(response.Address_Line2);
                $("#shipFromAttentionName").val(
                    response.FirstName + " " + response.LastName
                );
                $("#shipFromPhoneNumber").val(response.PhoneNo);
                $("#shipFromProvinceStateCode").val(response.State_Code);
                $("#shipFromProvinceState").val(response.State_Name);
                $("#shipFromCity").val(response.Address_City);
                $("#shipFromPostalZipCode").val(response.Address_Pin);
                /*$('#').val(response.Address_State);*/
                $("#shipFromCountryOrTerritory").val(response.Country_Name);
                $("#shipFromCountryCode").val(response.Country_Code);
                $("#shipFromCountryId").val(response.Address_CountryId);
                $("#shipFromEmail").val(response.Email);
            }
        },
    });
}

/*Shipper account change*/
$("#shippersAccountNumber")
    .autocomplete({
        minLength: 2,
        source: function (request, response) {
            $.get(
                "/getShipper",
                {
                    query: request.term,
                    _token: "{{ csrf_token() }}",
                },
                function (data) {
                    response(data);
                }
            );
        },
        focus: function (event, ui) {
            // Prevent value from being inserted on focus
            event.preventDefault();
            // Show only the code in the input field
            $("#shippersAccountNumber").val(ui.item.Code);
        },
        select: function (event, ui) {
            swal({
                title: "Are you sure ??",
                text: "This will clear shipper's input information",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((allowClear) => {
                if (allowClear) {
                    // Set selection
                    $("#shippersAccountNumber").val(ui.item.Code);
                    $("#shippersAccountNumberID").val(ui.item.Id);
                    $("#shipFromName").val(ui.item.Name);
                    $("#shipFromAddressLineOne").val(ui.item.Address_Line1);
                    $("#shipFromAddressLineTwo").val(ui.item.Address_Line2);
                    $("#shipFromAttentionName").val(
                        ui.item.FirstName + " " + ui.item.LastName
                    );
                    $("#shipFromPhoneNumber").val(ui.item.PhoneNo);
                    $("#shipFromProvinceStateCode").val(ui.item.State_Code);
                    $("#shipFromProvinceState").val(ui.item.State_Name);
                    $("#shipFromCity").val(ui.item.Address_City);
                    $("#shipFromPostalZipCode").val(ui.item.Address_Pin);
                    $("#shipFromCountryOrTerritory").val(ui.item.Country_Name);
                    $("#shipFromCountryCode").val(ui.item.Country_Code);
                    $("#shipFromCountryId").val(ui.item.Address_CountryId);
                    $("#shipFromEmail").val(ui.item.Email);
                    $("#shipFromPOL").val(ui.item.PortName);
                    $("#shipFromPOLCode").val(ui.item.PortCode);
                    $("#shipFromPOLId").val(ui.item.PortID);
                }
            });
            return false;
        },
    })
    .autocomplete("instance")._renderItem = function (ul, item) {
    return $("<li>")
        .append("<div>" + item.Code + " - " + item.Name + "</div>")
        .appendTo(ul);
};

/*set currency*/
$("#currency").val($("#declaredValueForCarriageCurr").val());
let currency = $("#declaredValueForCarriageCurr").val();
/*set currency id*/
$("#declaredValueForCarriageCurrID").val(
    $("#declaredValueForCarriageCurr option:selected").attr("id")
);
$("#declaredValueForCarriageCurr").on("change", function () {
    $("#declaredValueForCarriageCurrID").val(
        $("#declaredValueForCarriageCurr option:selected").attr("id")
    );

    currency = $(this).val();
    $("#currency").val(currency);
    setStepThreeCurrency(currency);
});

setStepThreeCurrency(currency);
/*Set Billing currency to the table*/
function setStepThreeCurrency(currency) {
    $(".bilcurr").each(() => {
        $(".bilcurr").text(currency);
    });
}

$("#shippersAccountNumber").on("input", function () {
    $("#shippersAccountNumberID").val("");
});
/*Account on change */
$("#account").on("change", function () {
    swal({
        title: "Are you sure ??",
        text: "This will clear  shipper's input information",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    }).then((allowClear) => {
        if (allowClear) {
            $("#shippersAccountNumber").val("");
            $("#shippersAccountNumberID").val("");
            $("#shipFromName").val("");
            $("#shipFromAddressLineOne").val("");
            $("#shipFromAddressLineTwo").val("");
            $("#shipFromAttentionName").val("");
            $("#shipFromPhoneNumber").val("");
            $("#shipFromProvinceStateCode").val("");
            $("#shipFromProvinceState").val("");
            $("#shipFromCity").val("");
            $("#shipFromPostalZipCode").val("");
            $("#shipFromCountryOrTerritory").val("");
            $("#shipFromCountryCode").val("");
            $("#shipFromCountryId").val("");
            $("#shipFromEmail").val("");
        } else {
            $(this).val(0);
        }
    });
});

const dateInput = document.getElementById("submitionDate");

// Get today's date
const today = new Date();
today.setHours(0, 0, 0, 0); // Clear time portion

// Calculate the min and max date strings
const maxDate = today.toISOString().split("T")[0]; // today
const minDate = new Date(today);
minDate.setDate(today.getDate() - 10); // 10 days back

// Set the min and max attributes
dateInput.min = minDate.toISOString().split("T")[0];
dateInput.max = maxDate;

// $("form").on("submit", function (e) {
//     /* e.preventDefault();*/
//     $(".overlay").show();
// });

$("form").on("submit", function (e) {
    // Prevent default submission for testing (uncomment to inspect without submitting)
    // e.preventDefault();

    // Show overlay
    $(".overlay").show();

    // Log form data as a query string
    console.log("Form Data (Serialized):", $(this).serialize());

    // Log form data as an object for better readability
    let formData = $(this).serializeArray();
    let formDataObject = {};
    formData.forEach(function (item) {
        formDataObject[item.name] = item.value;
    });
    console.log("Form Data (Object):", formDataObject);
});

$("#sendMail").on("click", function () {
    $(".overlay").show();
});
// });
