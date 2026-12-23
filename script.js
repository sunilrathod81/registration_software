$(function () {
  $('#reg').on('submit', function (e) {
    e.preventDefault(); // stay on the same page

    const form = this;
    const button = $(this).find('button').prop('disabled', true);

    $.post('submit.php', $(form).serialize())
      .done(function (html) {
        $('#result').hide().html(html).fadeIn();
        form.reset();
      })
      .fail(function (xhr) {
        $('#result').html(xhr.responseText || '<p class="error">Could not reach the server. Try again.</p>').show();
      })
      .always(() => button.prop('disabled', false));
  });
});