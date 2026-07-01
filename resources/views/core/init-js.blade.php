<script type="text/javascript">
    "use strict";

    $(document).ready(function() {

        if ($('.chosen-select').length > 0) {
            $('.chosen-select').each(function() {
                $(this).chosen({
                    allow_single_deselect: true,
                    no_results_text: "Oops, no match found!",
                    width: "100%"
                });
            });
        }


        if ($(".owl-carousel").length > 0) {
            $(".owl-carousel").each(function() {
                $(this).owlCarousel({
                    loop: true,
                    margin: 10,
                    nav: true,
                    dots: false,
                    responsive: {
                        0: {
                            items: 1
                        },
                        600: {
                            items: 3
                        },
                        1000: {
                            items: 5
                        }
                    }
                });
            });
        }


        if ($('.tinymce-textarea').length > 0) {
            $('.tinymce-textarea').each(function() {
                tinymce.init({
                    selector: '.tinymce-textarea',
                    plugins: 'preview importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap pagebreak nonbreaking anchor insertdatetime advlist lists wordcount help charmap quickbars emoticons',
                    toolbar: 'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen preview save print | insertfile image media template link anchor codesample | ltr rtl',
                    height: $(this).data('height') || 730
                });
            });
        }
        
        const sortable = $('.sortable');
        if (sortable.length) {
            const axis = sortable.data('axis') ?? 'x';
            const config = (axis === 'xy')
                ? { tolerance: "pointer", scroll: true }
                : { axis };
        
            sortable.sortable(config);
        }
        
        const masonry = $('.masonry-layout');
        if (masonry.length) {
            masonry.isotope({
                itemSelector: masonry.data('item'),
                percentPosition: true,
                masonry: {
                    columnWidth: masonry.data('sizer')
                }
            });
        }
        
    });


    $(function() {
        // Date range picker
        if ($('.daterangepicker:not(.inited)').length) {
            $('.daterangepicker:not(.inited)').daterangepicker();
            $('.daterangepicker:not(.inited)').addClass('inited');
        }

        // icon picker
        if ($('.icon-picker:not(.inited)').length) {
            $('.icon-picker:not(.inited)').iconpicker();
            $('.icon-picker:not(.inited)').addClass('inited');
        }



        //Select 2
        // if ($('#ajaxModal select.ol-select2:not(.inited)').length) {
        //     $('#ajaxModal select.ol-select2:not(.inited)').select2({
        //         dropdownParent: $('#ajaxModal')
        //     });
        //     $('#ajaxModal select.ol-select2:not(.inited)').addClass('inited');
        // }
        // if ($('#right-modal select.ol-select2:not(.inited)').length) {
        //     $('#right-modal select.ol-select2:not(.inited)').select2({
        //         dropdownParent: $('#right-modal')
        //     });
        //     $('#right-modal select.ol-select2:not(.inited)').addClass('inited');
        // }
        // if ($('select.demo:not(.inited)').length) {
        //     $('select.demo:not(.inited)').select2();
        //     $('select.demo:not(.inited)').addClass('inited');
        // }

        // if ($('#ajaxModal select.select2:not(.inited)').length) {
        //     $('#ajaxModal select.select2:not(.inited)').select2({
        //         dropdownParent: $('#ajaxModal')
        //     });
        //     $('#ajaxModal select.select2:not(.inited)').addClass('inited');
        // }
        // if ($('#right-modal select.select2:not(.inited)').length) {
        //     $('#right-modal select.select2:not(.inited)').select2({
        //         dropdownParent: $('#right-modal')
        //     });
        //     $('#right-modal select.select2:not(.inited)').addClass('inited');
        // }
        // if ($('select.select2:not(.inited)').length) {
        //     $('select.select2:not(.inited)').select2();
        //     $('select.select2:not(.inited)').addClass('inited');
        // }

        //Text editor
        if ($('.text_editor:not(.inited)').length) {
            $('.text_editor:not(.inited)').summernote({
                height: 180,
                minHeight: null,
                maxHeight: null,
                focus: true,
            });
            $('.text_editor:not(.inited)').addClass('inited');
        }

        $('.tagify:not(.inited)').each(function(index, element) {
            var tagify = new Tagify(element, {
                placeholder: '{{ get_phrase('Enter your keywords') }}'
            });
            $(element).addClass('inited');
        });

        var formElement;
        if ($('.ajaxForm:not(.initialized)').length > 0) {
            $('.ajaxForm:not(.initialized)').ajaxForm({
                beforeSend: function(data, form) {
                    var formElement = $(form);
                },
                uploadProgress: function(event, position, total, percentComplete) {},
                complete: function(xhr) {

                    setTimeout(function() {
                        distributeServerResponse(xhr.responseText);
                    }, 400);

                    if ($('.ajaxForm.resetable').length > 0) {
                        $('.ajaxForm.resetable')[0].reset();
                    }
                },
                error: function(e) {
                    console.log(e);
                }
            });
            $('.ajaxForm:not(.initialized)').addClass('initialized');
        }
    });
</script>
