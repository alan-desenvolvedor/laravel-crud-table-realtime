$(document).ready(function() {
    
    var phoneBehavior = function (val) {
        return val.replace(/\D/g, "").length === 11
            ? "(00) 00000-0000"
            : "(00) 0000-00009";
    };
    var phoneOptions = {
        onKeyPress: function(val, e, field, options) {
            field.mask(phoneBehavior.apply({}, arguments), options);
        }
    };
    
    $(".mask_telefone").mask(phoneBehavior, phoneOptions);

    $(".mask_cpf").mask("000.000.000-00");

    $(".mask_cep").mask("00000-000");

});
