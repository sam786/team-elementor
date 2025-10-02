jQuery(document).ready(function($){
    if (!$.fn.select2) return;

    $('#te-skills').select2({
        tags: true,
        tokenSeparators: [','],
        placeholder: 'Select or type skills',
        width: '100%',
        ajax: {
            url: ajaxurl,
            dataType: 'json',
            delay: 250,
            data: function(params) {
                return { action: 'te_search_skills', q: params.term };
            },
            processResults: function(data) {
                return { results: data.map(function(item){ return {id: item.id, text: item.name}; }) };
            },
            cache: true
        },
        minimumInputLength: 1
    });
});
