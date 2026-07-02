(function(){
    
    return {
        
        init: function(){
            this.bindRedimensiona();
            this.bindTooltips();
            this.bindLinksMenu();
        },
        
        //Redimensiona o tamanho do menu
        bindRedimensiona: function(){
            let redimensionaObj = function(nome){
                let $obj = $(nome);
                let totalPadding = parseInt($obj.css('padding-top')) + parseInt($obj.css('padding-bottom'));
                $obj.height($(window).height() - totalPadding);
            }
        
            let redimensionaMenu = function(){
                redimensionaObj('aside');
                redimensionaObj('main');
                redimensionaObj('#wait-div');
            }
            
            $(document).ready(redimensionaMenu);
            $(window).resize(redimensionaMenu);
        },

        bindLinksMenu: function(){
            // 
        },

        bindTooltips: function(){
            $('[data-toggle="tooltip"]').tooltip({
                placement: 'bottom'
            });
        }

    }
    
})().init();

function wait(){
    $('div#wait-div').show();
}

function stopWait(){
    $('div#wait-div').hide();
}

if($.fn.dataTableExt){
    $.extend($.fn.dataTableExt.oSort, {
        "date-br-pre": function (a) {
            let ukDatea = a.split('/');
            let sum = (parseInt(ukDatea[2]) * 365 + parseInt(ukDatea[1]) * 30) + parseInt(ukDatea[0]);
            return sum;
        },
        "date-time-br-pre": function (a) {
            let ukDatea = a.split(' ')[0].split('/');
            let time = a.split(' ')[1].split(':');
            let sum = (parseInt(ukDatea[2]) * 365 + parseInt(ukDatea[1]) * 30) + parseInt(ukDatea[0]) + (parseInt(time[0]) + parseInt(time[1])/60)/24;
            return sum * 1;
        }   
    });
}

$.fn.setFocus = function() {
    this.focus();
    let thisVal = this.val();
    this.val('').val(thisVal);
    return this;
};

function empty( e ){
    switch( e ){
      case "":
      case 0:
      case "0":
      case null:
      case false:
      case typeof(e) == "undefined":
        return true;
      default:
        return false;
    }
}

jQuery.fn.onlyNumbers = function()
{
    return this.each(function()
    {
        $(this).keydown(function(e)
        {
            var key = e.charCode || e.keyCode || 0;
            // allow backspace, tab, delete, arrows, numbers and keypad numbers ONLY
            // home, end, period, and numpad decimal
            return (
                key == 8 || 
                key == 9 ||
                key == 46 ||
                key == 110 ||
                key == 190 ||
                (key >= 35 && key <= 40) ||
                (key >= 48 && key <= 57) ||
                (key >= 96 && key <= 105));
        });
    });
};