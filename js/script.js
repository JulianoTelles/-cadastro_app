document.addEventListener('DOMContentLoaded', function() {
    // Função de formatação de CNPJ
    window.formatCnpj = function(input) {
        let value = input.value.replace(/\D/g, ''); // Remove tudo que não é dígito
        
        // Limita a 14 dígitos
        if (value.length > 14) {
            value = value.substring(0, 14);
        }

        // Aplica a máscara: XX.XXX.XXX/XXXX-XX
        if (value.length > 2) {
            value = value.substring(0, 2) + '.' + value.substring(2);
        }
        if (value.length > 6) {
            value = value.substring(0, 6) + '.' + value.substring(6);
        }
        if (value.length > 10) {
            value = value.substring(0, 10) + '/' + value.substring(10);
        }
        if (value.length > 15) {
            value = value.substring(0, 15) + '-' + value.substring(15);
        }
        input.value = value;
    };

    // Função de formatação de CEP (XX.XXX-XXX)
    window.formatCep = function(input) {
        let value = input.value.replace(/\D/g, '');
        if (value.length > 5) {
            value = value.substring(0, 5) + '-' + value.substring(5, 8);
        }
        input.value = value;
    };

    // Função de formatação de Telefone (Ex: (XX) XXXXX-XXXX)
    window.formatPhone = function(input) {
        let value = input.value.replace(/\D/g, '');
        let formatted = '';

        if (value.length > 0) formatted += '(' + value.substring(0, 2);
        if (value.length > 2) formatted += ') ' + value.substring(2, 7);
        if (value.length > 7) formatted += '-' + value.substring(7, 11);
        
        input.value = formatted;
    };
});