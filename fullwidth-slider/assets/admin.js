(function($){
  function renumber(){}
  function addSlide(){
    const container = $('#fw-slider-fields');
    const count = container.find('.fw-slide-block').length;
    const tpl = $('#fw-slide-template').html()
      .replaceAll('{{index}}', count)
      .replaceAll('{{index_plus}}', count+1);
    container.append(tpl);
    renumber();
  }
  $(document).on('click', '#fw-add-slide', function(e){
    e.preventDefault();
    addSlide();
  });
  $(document).on('click', '.fw-remove-slide', function(e){
    e.preventDefault();
    $(this).closest('.fw-slide-block').remove();
    renumber();
  });
  let frame;
  $(document).on('click', '.fw-upload', function(e){
    e.preventDefault();
    const $btn = $(this);
    const $input = $btn.closest('label').find('input.fw-image-url');
    if (frame) { frame.open(); return; }
    frame = wp.media({
      title: 'Select or Upload Image',
      button: { text: 'Use this image' },
      multiple: false
    });
    frame.on('select', function(){
      const attachment = frame.state().get('selection').first().toJSON();
      $input.val(attachment.url);
    });
    frame.open();
  });
})(jQuery);
