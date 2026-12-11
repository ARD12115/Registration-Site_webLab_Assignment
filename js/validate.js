// Client-side rules (the server re-checks everything in PHP)
var Validator = {
  rules: {
    full_name: function(v){ return /^[A-Za-z .'-]{3,50}$/.test(v) || 'Enter your name (3-50 letters).'; },
    email: function(v){ return /^\S+@\S+\.\S+$/.test(v) || 'Enter a valid email address.'; },
    phone: function(v){ return /^\d{10}$/.test(v.replace(/\D/g,'')) || 'Enter a 10-digit phone number.'; },
    dob: function(v){
      if(!v) return 'Enter your date of birth.';
      var d=new Date(v), now=new Date(), age=now.getFullYear()-d.getFullYear();
      if(now < new Date(now.getFullYear(), d.getMonth(), d.getDate())) age--;
      return (d<=now && age>=16) || 'You must be at least 16 years old.';
    },
    course: function(v){ return !!v || 'Select a course.'; },
    address: function(v){ return (v.length>=10 && v.length<=200) || 'Address must be 10-200 characters.'; }
  },
  show: function($f, msg){ $f.find('.err').text(msg||''); $f.toggleClass('bad', !!msg); },
  check: function($form){
    var ok = true;
    $.each(this.rules, function(name, fn){
      var $el=$form.find('[name="'+name+'"]'), r=fn($.trim($el.val()));
      Validator.show($el.closest('.f'), r===true ? '' : r); if(r!==true) ok=false;
    });
    var $g=$form.find('[name=gender]').closest('.f');
    if(!$form.find('[name=gender]:checked').length){ Validator.show($g,'Select a gender.'); ok=false; } else Validator.show($g,'');
    var $d=$form.find('[name=declaration]').closest('.f');
    if(!$form.find('[name=declaration]:checked').length){ Validator.show($d,'Please accept the declaration.'); ok=false; } else Validator.show($d,'');
    return ok;
  }
};
$(function(){
  $('#reg-form').on('blur','input[name],select,textarea',function(){
    var fn=Validator.rules[this.name]; if(!fn) return;
    var r=fn($.trim($(this).val())); Validator.show($(this).closest('.f'), r===true?'':r);
  });
});
