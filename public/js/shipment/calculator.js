$(document).ready(function() {
    // Log initialization
    console.log('Discount script initialized at', new Date().toISOString());

    // 1. Toggle visibility of discount options and results based on checkbox
    $('#applyDiscount').on('change', function() {
        const isChecked = $(this).is(':checked');
        console.log('Discount checkbox changed:', {
            isChecked: isChecked
        });

        if (isChecked) {
            $('#discountOptions').show();
            $('#discountResults').show();
            console.log('Discount options and results shown');
        } else {
            $('#discountOptions').hide();
            $('#discountResults').hide();
            $('.discountAmount').text('0.00');
            $('.discountedTotalTblDisp').text('0.00');
            console.log('Discount options and results hidden, reset discountAmount and discountedTotal');
        }
    });

    // 2. Calculate discount when a service provider is selected or discount value changes
    function updateDiscount() {
        console.log('Starting discount calculation');

        if (!$('#applyDiscount').is(':checked')) {
            $('.discountAmount').text('0.00');
            $('.discountedTotalTblDisp').text('0.00');
            $('#discountResults').hide();
            console.log('Discount not applied, checkbox unchecked. Resetting values and hiding discount results');
            return;
        }

        const selectedProvider = $('input[name="spchangePreferredProviderCode"]:checked');
        if (!selectedProvider.length) {
            console.log('No service provider selected, skipping discount calculation');
            return; // No provider selected, exit
        }

        const providerDetails = JSON.parse(selectedProvider.attr('data-details'));
        const totalPayable = parseFloat(providerDetails.TotalPayable) || 0;
        const discountValue = parseFloat($('#discountValue').val()) || 0;

        console.log('Discount calculation inputs:', {
            totalPayable: totalPayable,
            discountValue: discountValue,
            provider: providerDetails.ServiceProviderName
        });

        // Calculate percentage discount
        let discountAmount = (totalPayable * discountValue) / 100;
        console.log('Percentage discount calculated:', {
            percentage: discountValue,
            discountAmount: discountAmount
        });

        // Ensure discount doesn't exceed total payable
        discountAmount = Math.min(discountAmount, totalPayable);
        console.log('Adjusted discount amount (capped at total payable):', discountAmount);

        // Calculate discounted total
        const discountedTotal = totalPayable - discountAmount;
        console.log('Calculated discounted total:', discountedTotal);

        // Update display
        $('.discountAmount').text(formatCurrency(discountAmount));
        $('.discountedTotalTblDisp').text(formatCurrency(discountedTotal));
        console.log('Updated UI with:', {
            discountAmount: formatCurrency(discountAmount),
            discountedTotal: formatCurrency(discountedTotal)
        });
    }

    // Trigger discount calculation on provider selection
    $(document).on('change', 'input[name="spchangePreferredProviderCode"]', function() {
        const providerDetails = JSON.parse($(this).attr('data-details'));
        console.log('Service provider selected:', {
            providerCode: $(this).val(),
            providerName: providerDetails.ServiceProviderName,
            totalPayable: providerDetails.TotalPayable
        });
        updateDiscount();
    });

    // Trigger discount calculation on discount value change
    $('#discountValue').on('change keyup', function() {
        console.log('Discount input changed:', {
            input: $(this).attr('id'),
            value: $(this).val()
        });
        updateDiscount();
    });

    // Ensure formatCurrency is available (from your original code)
    function formatCurrency(total) {
        if (total < 0) {
            total = Math.abs(total);
            console.log('Negative total detected, converted to absolute:', total);
        }
        const formatted = parseFloat(total, 10).toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, "$1,").toString();
        console.log('Formatted currency:', formatted);
        return formatted;
    }
});
