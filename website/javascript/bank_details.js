(function(){
    function updateFieldVisibility(method){
        var show = function(id, visible){
            var el = document.getElementById(id);
            if (!el) return;
            el.style.display = visible ? '' : 'none';
        };
        var label = document.getElementById('label-bank-account');
        // Defaults
        show('row-bank-name', false);
        show('row-account-holder-name', false);
        show('row-swift-bic', false);
        show('row-iban', false);
        show('row-bank-account', false);
        if (label) label.textContent = 'Bank Account Number';

        switch ((method||'').toLowerCase()){
            case 'sepa':
                show('row-iban', true);
                show('row-account-holder-name', true);
                // No bank account number for SEPA
                break;
            case 'wire':
                show('row-bank-name', true);
                show('row-swift-bic', true);
                show('row-bank-account', true);
                if (label) label.textContent = 'Bank Account Number';
                break;
            case 'bank_transfer':
                show('row-bank-name', true);
                show('row-account-holder-name', true);
                show('row-bank-account', true);
                if (label) label.textContent = 'Bank Account Number';
                break;
            case 'credit_card':
                show('row-bank-account', true);
                if (label) label.textContent = 'Card Number';
                break;
            case 'paypal':
                show('row-bank-account', true);
                if (label) label.textContent = 'Account Identifier';
                break;
            default:
                // Unknown method -> hide all optional
                break;
        }
    }
    var select = document.querySelector('select[name="payment_method"]');
    if (select){
        updateFieldVisibility(select.value);
        select.addEventListener('change', function(){
            updateFieldVisibility(select.value);
        });
    }
})();
