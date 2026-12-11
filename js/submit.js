$(function(){
  $('#print-btn').on('click',function(){ window.print(); });
  $('#reg-form').on('submit',function(e){
    e.preventDefault();
    var $form=$(this);
    if(!Validator.check($form)){ $form.find('.bad:first').find('input,select,textarea').first().focus(); return; }
    var $btn=$form.find('[type=submit]').prop('disabled',true).text('Submitting...');
    $.ajax({url:'process.php',method:'POST',data:$form.serialize(),dataType:'json',headers:{'X-Requested-With':'XMLHttpRequest'}})
      .done(function(res){
        if(res.success){
          $('#form-area').hide(); $('#result').html(res.html); $('html,body').scrollTop(0);
          $('#print-btn').on('click',function(){ window.print(); });
        } else {
          $.each(res.errors,function(name,msg){ Validator.show($form.find('[name="'+name+'"],[name="'+name+'[]"]').first().closest('.f'),msg); });
        }
      })
      .fail(function(){ alert('Could not reach the server. Please try again.'); })
      .always(function(){ $btn.prop('disabled',false).text('Submit application'); });
  });
});
