const sendAnalysis = (box, url, data) => {
  const buttons = box.find('button');
  const message = box.find('.analysis-message');

  buttons.prop('disabled', true);
  message.removeClass('text-danger').text('Sedang diproses...');

  const showError = text => {
    buttons.prop('disabled', false);
    message.addClass('text-danger').text(text);
    bootstrap.Collapse.getOrCreateInstance(box.find('.analysis-form')[0], { toggle: false }).show();
  };

  $.ajax({
    url: url,
    type: 'POST',
    data: data,
    dataType: 'json',
    timeout: 30000,
    success: response => {
      if (response.status) {
        loadData($('#search').val());
      } else {
        showError(response.message);
      }
    },
    error: xhr => {
      showError(xhr.responseJSON?.message ?? 'Server tidak merespons. Coba lagi atau isi manual.');
    }
  });
};

$('#result').on('click', '.analysis-ai', function() {
  const box = $(this).closest('.article-analysis');

  sendAnalysis(box, '../handlers/article-analyze.php', { id: box.data('id') });
});

$('#result').on('submit', '.analysis-form', function(event) {
  event.preventDefault();

  const box = $(this).closest('.article-analysis');
  const data = $(this).serialize() + '&id=' + box.data('id');

  sendAnalysis(box, '../handlers/article-analysis-save.php', data);
});