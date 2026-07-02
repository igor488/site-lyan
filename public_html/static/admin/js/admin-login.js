(function(){
    
    return {

        $alert: $('div#alert'),
        $login: $('input#user-login'),
        $password: $('input#user-password'),
        $button: $('button#btn-login'),
      
        init: function(){

            this.$login.focus();

            $('input').on('keypress', (event) => {
                if(event.which == 13) {
                    this.verifyAuth();
                }
            });

            this.$button.on('click', () => {
                this.verifyAuth();
            });

        },

        verifyAuth: function(){

            let login = this.$login.val().trim();
            let password = this.$password.val().trim();

            if(login.length === 0){
                this.showError('Informe seu nome de usuário!');
                this.$login.focus();
                return;
            }

            if(password.length === 0){
                this.showError('Informe sua senha!');
                this.$password.focus();
                return;
            }

            this.hideError(() => {
                this.sendAuth(login, password);
            });

        },

        sendAuth: function(login, password){

            $.ajax({
                url: base_url + '/admin/auth',
                type: 'post',
                dataType: 'json',
                data: {
                    login,
                    password
                },
                beforeSend: () => {
                    this.inputsEnable(false);
                },
                error: (jqXHR, textStatus, errorThrown) => {
                    this.showError('Erro: ' + jqXHR.status + ' - ' + jqXHR.statusText);
                    this.inputsEnable(true);
                },
                success: (data, textStatus, jqXHR) => {
                    this.hideError();
                    if(data.status){
                        this.$login.val('');
                        this.$password.val('');
                        window.location.reload();
                    } else {
                        this.showError('Login ou senha errado.');
                        this.inputsEnable(true);
                    }
                }
            });

        },
        
        inputsEnable(enable){
            [this.$login, this.$password, this.$button].forEach((element) => {
                if(enable === true){
                    element.removeAttr('disabled').removeClass('disabled');
                } else {
                    element.attr('disabled','true').addClass('disabled');
                }
            });
        },

        showError: function(str){
            this.$alert.html(str).show(100);
        },

        hideError: function(callback){
            this.$alert.hide(100, () => {
                this.$alert.html('');
                if(callback){
                    callback();
                }
            });
        }
        
    }
    
})().init();