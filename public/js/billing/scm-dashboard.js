$(document).ready(function () {
  // Initialize calculations when modal is shown
  $("#addChargesModal").on("shown.bs.modal", function () {
    console.log("SCM Dashboard: Initializing calculation logic");

    let lastExchangeRate = null; // Track last known exchange rate
    let monitorInterval = null; // Store interval reference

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
        $("#rateCurrency").find("option:selected").data("code") || "N/A";
      const amountInBaseCurrency = amount * exchangeRate;
      $("#amountInBaseCurrency").val(amountInBaseCurrency.toFixed(2));
      console.log("calculateAmountInBaseCurrency:", {
        amount: amount.toFixed(2),
        exchangeRate: exchangeRate.toFixed(5),
        currencyCode: currencyCode,
        amountInBaseCurrency: amountInBaseCurrency.toFixed(2),
      });

      // Update last known exchange rate
      lastExchangeRate = exchangeRate;
    }

    // Continuous monitor for exchange rate changes
    function startExchangeRateMonitor() {
      // Clear any existing interval
      if (monitorInterval) {
        clearInterval(monitorInterval);
      }

      // Monitor every 200ms
      monitorInterval = setInterval(function () {
        const currentRate = parseFloat($("#exchangeRate").val()) || 0;

        // If exchange rate changed, recalculate
        if (currentRate !== lastExchangeRate && currentRate > 0) {
          console.log("Monitor detected exchange rate change:", lastExchangeRate, "->", currentRate);
          calculateAmountInBaseCurrency();
        }
      }, 200);

      console.log("Exchange rate monitor started");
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
      console.log("Exchange rate input event: exchangeRate=", $(this).val());
      calculateAmountInBaseCurrency();
    });

    // Update amountInBaseCurrency when currency changes
    $("#rateCurrency").on("change", function () {
      const currencyCode =
        $(this).find("option:selected").data("code") || "N/A";
      console.log("Currency changed: currencyCode=", currencyCode);

      // Force recalculation after a delay to let AJAX complete
      setTimeout(function () {
        console.log("Forcing recalculation after currency change. Exchange rate:", $("#exchangeRate").val());
        calculateAmountInBaseCurrency();
      }, 1500); // 1.5 second delay
    });

    // Start continuous monitoring
    startExchangeRateMonitor();

    // Trigger initial calculation
    // console.log("Initial calculation triggered");
    // calculateAmount();
  });

  // Reset calculated fields and stop monitor on modal close
  $("#addChargesModal").on("hidden.bs.modal", function () {
    console.log("SCM Dashboard: Resetting calculated fields");
    $("#amount").val("0.00");
    $("#amountInBaseCurrency").val("0.00");

    // Clear the monitor interval
    if (window.exchangeRateMonitor) {
      clearInterval(window.exchangeRateMonitor);
    }
  });
});
