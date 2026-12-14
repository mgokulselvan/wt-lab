$(document).ready(function () {
  var $msg = $('#msg');
  var $form = $('form');

  function value(name) {
    return ($('[name="' + name + '"]').val() || '').trim();
  }

  function show(message, ok) { $msg.text(message).toggleClass('ok', ok); }

  $('form').on('submit', function (event) {
    event.preventDefault();

    var errors = [];
    var email = value('email');
    var phone = value('phone');
    var github = value('github');

    if (!value('name')) errors.push('Please enter your full name.');
    if (!email) errors.push('Please enter your email address.');
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push('Enter a valid email address.');

    if (!phone) errors.push('Please enter your phone number.');
    else if (!/^[0-9+()\-\s]{7,20}$/.test(phone)) errors.push('Enter a valid phone number.');

    if (!value('college')) errors.push('Please enter your college name.');
    if (!value('usn')) errors.push('Please enter your USN / Student ID.');
    if (!value('semester')) errors.push('Choose your current semester.');

    if (!$('input[name="interests[]"]:checked').length) errors.push('Choose at least one area of interest.');
    if (!$('input[name="experience"]:checked').length) errors.push('Choose your experience level.');
    if (github && !/^https?:\/\/\S+$/i.test(github)) errors.push('Enter a valid URL starting with http:// or https://.');
    if (!value('reason')) errors.push('Tell us why you want to join.');

    if (errors.length) {
      show(errors.join(' '), false);
      return;
    }

    $.ajax({
      url: 'save.php',
      type: 'POST',
      data: $form.serialize(),
      dataType: 'json',
      success: function () { $form.trigger('reset'); show('Submitted!', true); },
      error: function (xhr) { show((xhr.responseJSON && xhr.responseJSON.error) || 'Could not save. Please try again.', false); }
    });
  });

  $('form').on('reset', function () {
    $msg.text('');
  });
});
