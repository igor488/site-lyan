(function () {
    return {

        init: function () {

            let $divCookies = $('div.div-cookies');
            let cookieName = 'aceito-cookies-rowa';

            $('button#btn-cookies').on('click', () => {
                $divCookies.fadeOut(350);
                this.setCookie(cookieName, 'aceito', 1);
            });

            if(this.getCookie(cookieName) != 'aceito'){
                setTimeout(() => {
                    $divCookies.fadeIn(350);
                }, 150);
            }

        },

        setCookie(cname, cvalue, exdays) {
            var d = new Date();
            d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
            var expires = 'expires=' + d.toUTCString();
            document.cookie = cname + '=' + cvalue + ';' + expires + ';path=/;domain=' + window.location.host;
        },

        getCookie(cname) {
            var name = cname + '=';
            var decodedCookie = decodeURIComponent(document.cookie);
            var ca = decodedCookie.split(';');
            for (var i = 0; i < ca.length; i++) {
                var c = ca[i];
                while (c.charAt(0) == ' ') {
                    c = c.substring(1);
                }
                if (c.indexOf(name) == 0) {
                    return c.substring(name.length, c.length);
                }
            }

            return '';
        }

    }
})().init();