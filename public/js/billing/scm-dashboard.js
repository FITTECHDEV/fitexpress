$(document).ready(function () {
    // Initialize calculations when modal is shown
    $("#addChargesModal").on("shown.bs.modal", function () {
        console.log("SCM Dashboard: Initializing calculation logic");

        // Calculate Amount (Quantity * Rate)
        function calculateAmount() {
            const quantity = parseFloat($("#quantity").val()) || 0;
            const rate = parseFloat($("#rate").val()) || 0;
            const amount = quantity * rate;
            $("#amount").val(amount.toFixed(2));
            console.log(
                "calculateAmount: quantity=",
                quantity,
                "rate=",
                rate,
                "amount=",
                amount.toFixed(2)
            );
            calculateAmountInBaseCurrency();
        }

        // Calculate Amount in Base Currency (Amount * Exchange Rate for KES)
        function calculateAmountInBaseCurrency() {
            const amount = parseFloat($("#amount").val()) || 0;
            const exchangeRate = parseFloat($("#exchangeRate").val()) || 1;
            const currencyCode =
                $("#rateCurrency").find("option:selected").data("code") ||
                "N/A";
            const amountInBaseCurrency = amount * exchangeRate; // Multiply to convert to KES
            $("#amountInBaseCurrency").val(amountInBaseCurrency.toFixed(2));
            console.log("calculateAmountInBaseCurrency:", {
                amount: amount.toFixed(2),
                exchangeRate: exchangeRate.toFixed(5),
                currencyCode: currencyCode,
                amountInBaseCurrency: amountInBaseCurrency.toFixed(2),
            });
        }

        // Trigger calculations on quantity or rate change
        $("#quantity, #rate").on("input", function () {
            console.log(
                "Input changed: field=",
                $(this).attr("id"),
                "value=",
                $(this).val()
            );
            calculateAmount();
        });

        // Update amountInBaseCurrency when exchange rate changes
        $("#exchangeRate").on("change input", function () {
            console.log("Exchange rate changed: exchangeRate=", $(this).val());
            calculateAmountInBaseCurrency();
        });

        // Update amountInBaseCurrency when currency changes
        $("#rateCurrency").on("change", function () {
            const currencyCode =
                $(this).find("option:selected").data("code") || "N/A";
            console.log("Currency changed: currencyCode=", currencyCode);
            // Wait for inline script to update #exchangeRate via AJAX
            setTimeout(function () {
                console.log(
                    "After currency change delay: exchangeRate=",
                    $("#exchangeRate").val()
                );
                calculateAmountInBaseCurrency();
            }, 1000); // Delay to allow AJAX completion
        });

        // Trigger initial calculation
        console.log("Initial calculation triggered");
        calculateAmount();
    });

    // Reset calculated fields on modal close
    $("#addChargesModal").on("hidden.bs.modal", function () {
        console.log("SCM Dashboard: Resetting calculated fields");
        $("#amount").val("0.00");
        $("#amountInBaseCurrency").val("0.00");
    });

    // Toggle show more/less columns
    // $(".toggle-columns").on("click", function () {
    //     const tableId = $(this).data("table");
    //     const $table = $(`#${tableId}`);
    //     const isShowingMore = $table.hasClass("show-optional");

    //     if (isShowingMore) {
    //         // Hide optional columns
    //         $table.removeClass("show-optional");
    //         $(this).html('Show More <i class="mdi mdi-chevron-down"></i>');
    //     } else {
    //         // Show optional columns
    //         $table.addClass("show-optional");
    //         $(this).html('Show Less <i class="mdi mdi-chevron-up"></i>');
    //     }
    // });
});
