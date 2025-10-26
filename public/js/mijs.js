$(document).ready(function(){
    $("#cancelar-modal, #no-modal, #cerrar").click(function(){
        $("#modal-confirma").modal("hide");
    });

    $("#modal-confirma").on('show.bs.modal',function(e){
        $(this).find('.btn-ok').attr('href',$(e.relatedTarget).data('href'));
    });

    $('#unidad').select2({
        placeholder:'Seleccione una opcion',
        allowClear:true,
        with: '100%' 
    });
    
    $('#categoria').select2({
        placeholder:'Seleccione una opcion',
        allowClear:true,
        with: '100%' 
    }); 

    setTimeout(function(){
        $('.select2-selection--single').addClass('form-control').css({
            'height': '35px',
            'line-height': '35px',
            'padding': '4px 5px',
        });
    }, 0);

    if($('.is-invalid').length > 0) {
        $('.is-invalid').each(function (){
            let selectId = $(this).attr('id');
            $('#' + selectId).next('.select2-container').addClass('is-invalid');

        });
    }

});//final de document