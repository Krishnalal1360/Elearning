$(document).ready(function() {
  'use strict';

  $('.js-ExamType').select2({
    closeOnSelect: false,
    placeholder: 'Select',
    allowHtml: true,
    allowClear: true,
    tags: true
  });
});
