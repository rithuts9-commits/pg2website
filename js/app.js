$(function(){
  var $form = $('#appForm');
  var $result = $('#result');

  $form.on('submit', function(e){
    e.preventDefault();
    $result.addClass('hidden').empty();

    var $btn = $('#submitBtn');
    $btn.prop('disabled', true).text('Submitting...');

    $.ajax({
      url: $form.attr('action'),
      method: 'POST',
      data: $form.serialize(),
      dataType: 'json'
    }).done(function(resp){
      if (!resp) return showError(['No response from server.']);
      if (!resp.success) return showError(resp.errors || ['Submission failed']);
      renderResult(resp.data);
    }).fail(function(xhr){
      var msg = 'An error occurred. ' + (xhr.responseJSON && xhr.responseJSON.errors ? xhr.responseJSON.errors.join(', ') : xhr.statusText);
      showError([msg]);
    }).always(function(){
      $btn.prop('disabled', false).text('Submit Application');
    });
  });

  function showError(errors){
    $result.removeClass('hidden').html('<div class="error"><strong>Submission error</strong><ul>'+
      errors.map(function(e){return '<li>'+escapeHtml(e)+'</li>'}).join('')+
      '</ul></div>');
  }

  function renderResult(data){
    var interests = (data.interests && data.interests.length) ? data.interests.join(', ') : 'None';
    var dob = data.dob ? data.dob : 'N/A';
    var html = '<div class="title">Application Submitted Successfully</div>'+
      '<small>Below is the information you submitted:</small>'+
      '<dl>'+
      '<dt>First Name</dt><dd>'+escapeHtml(data.firstName)+'</dd>'+
      '<dt>Last Name</dt><dd>'+escapeHtml(data.lastName)+'</dd>'+
      '<dt>Email</dt><dd>'+escapeHtml(data.email)+'</dd>'+
      '<dt>Phone</dt><dd>'+escapeHtml(data.phone || 'N/A')+'</dd>'+
      '<dt>DOB</dt><dd>'+escapeHtml(dob)+'</dd>'+
      '<dt>Gender</dt><dd>'+escapeHtml(data.gender || 'N/A')+'</dd>'+
      '<dt>Address</dt><dd>'+escapeHtml(data.address || 'N/A')+'</dd>'+
      '<dt>Course</dt><dd>'+escapeHtml(data.course || 'N/A')+'</dd>'+
      '<dt>Interests</dt><dd>'+escapeHtml(interests)+'</dd>'+
      '</dl>';

    $result.removeClass('hidden').html(html);
  }

  function escapeHtml(s){
    return String(s).replace(/[&<>\"']/g, function(c){ return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":"&#39;"}[c]; });
  }
});
