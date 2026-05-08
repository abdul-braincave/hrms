"use strict";

$(document).ready(function () {

    /**--------------------------------------------------------------------------------------
     * [SESSION MESSAGES]
     * @blade : layout/automationjs.blade.php
     * @description: show session set noty messages
     * -------------------------------------------------------------------------------------*/
    if ($("#js-trigger-session-message").length) {
        var session_message = $("#js-trigger-session-message").attr('data-message');
        var message_type = $("#js-trigger-session-message").attr('data-type');
        NX.notification({
            'type': message_type,
            'duration': 7000,
            'message': session_message,
        });
    }

    /**--------------------------------------------------------------------------------------
     * [FORCE PASSWORD CHANGE]
     * @blade : layout/automationjs.blade.php
     * @description: force password change for new users
     * -------------------------------------------------------------------------------------*/
    if ($("#js-trigger-force-password-change").length) {
        //close any open modals
        $('.modal').modal('hide');
        //show password reset popup
        $("#js-trigger-force-password-change").trigger('click');
    }



    /**--------------------------------------------------------------------------------------
     * [LOAD DYNAMIC CONTENT]
     * @blade : layout/automationjs.blade.php
     * @description: force password change for new users
     * -------------------------------------------------------------------------------------*/
    if ($("#js-trigger-dynamic-modal").length) {
        var trigger_id = $("#js-trigger-dynamic-modal").attr('data-payload');
        //show password reset popup
        $(trigger_id).trigger('click');
    }



    /**--------------------------------------------------------------------------------------
     * [POLLING - GENERAL]
     * @blade : layout/foo.blade.php
     * @description: polling timers
     * -------------------------------------------------------------------------------------*/
    if ($("#js-trigger-general-polling").length) {
        function nxTimerPolling() {
            nxAjaxUxRequest($("#js-trigger-general-polling"));
            setTimeout(nxTimerPolling, 15000);
        };
        nxTimerPolling();
    }



    /**--------------------------------------------------------------------------------------
     * [POLLING - TIMERS]
     * @blade : layout/foo.blade.php
     * @description: polling genereal
     * -------------------------------------------------------------------------------------*/
    if ($("#js-trigger-general-timers").length) {
        function nxGeneralPolling() {
            nxAjaxUxRequest($("#js-trigger-general-timers"));
            setTimeout(nxGeneralPolling, 15000);
        };
        nxGeneralPolling();
    }


    /**--------------------------------------------------------------------------------------
     * [POLLING - TOP NAV TIMER]
     * @blade : layout/foo.blade.php
     * @description: polling genereal
     * -------------------------------------------------------------------------------------*/
    if ($("#js-trigger-topnav-timer").length) {
        function nxGeneralPolling() {
            nxAjaxUxRequest($("#js-trigger-topnav-timer"));
            setTimeout(nxGeneralPolling, 15000);
        };
        nxGeneralPolling();
    }




    /**--------------------------------------------------------------------------------------
     * [SESSION MESSAGES]
     * @blade : layout/automationjs.blade.php
     * @description: show session set noty messages
     * -------------------------------------------------------------------------------------*/
    if ($("#js-trigger-session-message").length) {
        var session_message = $("#js-trigger-session-message").attr('data-message');
        var message_type = $("#js-trigger-session-message").attr('data-type');
        NX.notification({
            'type': message_type,
            'duration': 7000,
            'message': session_message,
        });
    }


});




/**--------------------------------------------------------------------------------------
 * [MAIN MENU SCROLL BAR]
 * @description: show scroll bar
 * -------------------------------------------------------------------------------------*/
function nxSettingsLeftMenuScroll() {
    const navLeftScroll = new PerfectScrollbar('#settings-scroll-sidebar', {
        wheelSpeed: 2,
        wheelPropagation: true,
        minScrollbarLength: 20
    });
}
$(document).ready(function () {
    if ($("#settings-scroll-sidebar").length) {
        //add special class to menu items that have submenu
        $(".sidenav-menu-item").has("ul").addClass('has-submenu');

        //special sub menu highlighting for ajax link
        $(".js-submenu-ajax").on('click', function () {
            $(".js-submenu-ajax").removeClass('active');
            $("a.active").removeClass('active');
            $(this).addClass('active');
        });
        //autoscroll menu
        nxSettingsLeftMenuScroll();
    }
});


/**--------------------------------------------------------------------------------------
 * [CATEGORIES]
 * @page : settings/categories
 * @description: javascript for the categories section (in settings)
 * -------------------------------------------------------------------------------------*/
function NXBootCategories() {

    if ($("#categories-table-wrapper").length) {

        //variables
        var page_section = $("#categories-table-wrapper").attr('data-payload');


        //activate left menu, specifically for ticket departments
        if (page_section == 'ticket') {
            var current_state = $("#settings-menu-tickets").attr('aria-expanded');
            if (current_state == 'false') {
                $("#settings-menu-tickets").trigger('click');
                $("#settings-menu-tickets-departments").addClass('active');
            }
            //exit
            return;
        }
    }

    //activate left menu item
    var current_state = $("#settings-menu-categories").attr('aria-expanded');
    if (current_state == 'false') {
        $("#settings-menu-categories").trigger('click');
        $("#settings-menu-categories-" + page_section).addClass('active');
    }

}



/**--------------------------------------------------------------------------------------
 * [CATEGORIES - CREATE AND EDIT]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXCategoriesCreate() {
    //add category - form validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            category_name: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });

}

/**--------------------------------------------------------------------------------------
 * [CARDS - BOOT JAVASCRIPT FOR ALL ACTIONS ON THE CARD
 * @blade : task\modal.blade.php
 * @description: all he jsactionson cards
 * -------------------------------------------------------------------------------------*/
function NXBootCards() {

    //comments
    if ($("#cardModal").length) {

        //focus on the editor
        $(document).on('click', '#card-coment-placeholder-input', function () {
            tinymce.get('card-comment-tinmyce').setContent('');
            $("#card-coment-placeholder-input-container").hide();
            $("#card-comment-tinmyce-container").show();
            tinymce.execCommand('mceFocus', true, 'card-comment-tinmyce');
        });

        //close editor
        $(document).on('click', '#card-comment-close-button', function () {
            $("#card-comment-tinmyce-container").hide();
            $("#card-coment-placeholder-input-container").show();
        });
        //post comment
        $(document).off('click', '#card-comment-post-button').on('click', '#card-comment-post-button', function (e) {
            $("#card-comment-tinmyce-container").hide();
            $("#card-coment-placeholder-input-container").show();
            nxAjaxUxRequest($(this));
        });
    }

    //EDIT DESCRIPTION   
    if ($("#cardModal").length) {
        NX.card_description = $("#card-description-container");
        NX.card_descrition_selector = '#card-description-container';
        NX.card_description_submit = $("#card-description-submit");
        NX.card_description_edit = $("#card-description-edit");
        NX.card_description_input = $("#card-description-input");

        //edit button clicked
        $(document).on('click', '#card-description-button-edit', function () {
            tinymce.remove("#card-description-container");
            NX.card_description_original_text = NX.card_description.html();
            NX.card_description_height = NX.card_description.outerHeight();
            NX.card_description.addClass('card-tinymce-textarea');
            NX.card_description_edit.hide();
            NX.card_description_submit.show();
            nxTinyMCEBasic(NX.card_description_height, NX.card_descrition_selector);
        });
        //cancel button clicked
        $(document).on('click', '#card-description-button-cancel', function () {
            NX.card_description.removeClass('card-tinymce-textarea');
            NX.card_description_submit.hide();
            NX.card_description_edit.show();
            tinymce.remove("#card-description-container");
            NX.card_description.html(NX.card_description_original_text);
        });
        $(document).off('click', '.js-description-save').on('click', '.js-description-save', function () {
            NX.card_description_input.val(NX.card_description.html());
            NX.card_description.removeClass('card-tinymce-textarea');
            NX.card_description_submit.hide();
            NX.card_description_edit.show();
            tinymce.remove("#card-description-container");
            $("#card-description-container").html('<div class="loading w-px-150 h-px-30"></div>');
            nxAjaxUxRequest($(this));
        });
    }

    //CARD TITLE
    if ($("#cardModal").length) {
        NX.card_title_edit_original = '';
        //start
        $(document).on('click', '#card-title-editable', function () {
            NX.card_title_edit_original = $(this).html();
            $(this).hide();
            $(".card-title-input").val(NX.card_title_edit_original);
            $("#card-title-edit").show();
        });
        //cancel
        $(document).on('click', '#card-title-button-cancel', function () {
            $("#card-title-editable").html(NX.card_title_edit_original);
            $("#card-title-edit").hide();
            $("#card-title-editable").show();
        });
        //show loading annimation
        $(document).on('click', '#card-title-button-save', function () {
            $("#card-title-editable").html('<div class="loading w-px-150 h-px-30"></div>');
            $("#card-title-edit").hide();
            $("#card-title-editable").show();
            nxAjaxUxRequest($(this));
        });
    }


    /** -------------------------------------------
     * COMMENTS TEXT EDITOR
     *--------------------------------------------*/
    if ($("#cardModal").length) {

        tinymce.execCommand('mceRemoveEditor', true, 'card-comment-tinmyce');
        //initialize
        tinymce.init({
            selector: '#card-comment-tinmyce',
            mode: 'exact',
            theme: "modern",
            skin: 'light',
            branding: false,
            menubar: false,
            statusbar: false,
            plugins: [
                "advlist autolink lists link image preview",
                "paste autoresize"
            ],
            height: 200,
            toolbar: 'bold link bullist numlist blockquote',
            //autosave/update text area
            setup: function (editor) {
                editor.on('change', function () {
                    editor.save();
                });
            }
        });
    }



    /** -------------------------------------------
     * OTHER ACTIONS
     *--------------------------------------------*/
    if ($("#cardModal").length) {
        //default date pickers
        $(document).find(".card-pickadate").datepicker({
            format: NX.date_picker_format,
            language: "lang",
            autoclose: true,
            class: "datepicker-default",
            todayHighlight: false
        });

        //reset date
        $('.card-pickadate').datepicker('clearDates');
        //ajax request
        $('.card-pickadate').on('changeDate', function (e) {
            //update form date
            $("#" + $(this).attr('data-hidden-field')).val(moment(e.date).format('YYYY-MM-DD'));
            //update value
            $("#" + $(this).attr('data-container')).html(moment(e.date).format(NX.date_moment_format));
            //send request
            nxAjaxUxRequest($(this));
        });


        /** -------------------------------------------------------------------------------
         *  Something in the left panel or datepicker or other popover has been clicked
         *  - close any static popover windows
         * ------------------------------------------------------------------------------- */
        $(document).on('click', '#card-left-panel, .js-card-settings-button, .card-pickadate', function () {
            $('.js-card-settings-button-static').popover('hide');
        });

        $(document).on('click', '#card-leads-left-panel, .js-card-settings-button, .card-pickadate', function () {
            $('.js-card-settings-button-static').popover('hide');
        });

        /** ---------------------------------------------------
         *  Right panel settings buttons
         *  - basic actions buttons
         *  - auto close
         * -------------------------------------------------- */
        $(document).find(".js-card-settings-button").each(function () {
            $(this).popover({
                html: true,
                sanitize: false, //The HTML is NOT user generated
                placement: 'bottom',
                offset: '-65,0',
                trigger: 'focus',
                template: NX.basic_popover_template,
                title: $(this).attr('data-title'),
                content: function () {
                    //popover elemenet
                    return $('#' + $(this).attr('data-popover-content')).html();
                }
            });
        });

        /** ---------------------------------------------------
         *  Right panel settings buttons
         *  - basic actions buttons
         *  - no auto close
         * -------------------------------------------------- */
        $(document).find(".js-card-settings-button-static").each(function () {
            $(this).popover({
                html: true,
                sanitize: false, //The HTML is NOT user generated
                placement: 'bottom',
                offset: '-65,0',
                template: NX.basic_popover_template,
                title: $(this).attr('data-title'),
                content: function () {
                    //popover elemenet
                    return $('#' + $(this).attr('data-popover-content')).html();
                }
            });
        });


        /** ------------------------------------------------------------------------------
         *  - close any other static popover windows
         * ------------------------------------------------------------------------------- */
        $(document).on('click', '.js-card-settings-button-static', function () {
            $('.js-card-settings-button-static').not(this).popover('hide');
        });



        /**-------------------------------------------------------------
         * EDITING TASK STATUS
         * ------------------------------------------------------------*/
        $(document).off('click', '.card-tasks-update-status-link').on('click', '.card-tasks-update-status-link', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //cart display element
            var $card_display_element = $("#card-task-status-text");
            //set current value text
            $(".popover-body").find("#current_task_status_text").val($card_display_element.html());
            //add loading
            $card_display_element.html('---');
            $card_display_element.attr('data-value', '');
            $card_display_element.addClass('loading');
            //set hidden form
            $(this).closest('.popover').find("#task_status").val($(this).attr('data-value'));
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });


        /**-------------------------------------------------------------
         * EDITING TASK PRIORITy
         * ------------------------------------------------------------*/
        $(document).off('click', '.card-tasks-update-priority-link').on('click', '.card-tasks-update-priority-link', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //cart display element
            var $card_display_element = $("#card-task-priority-text");
            //set current value text
            $(".popover-body").find("#current_task_priority_text").val($card_display_element.html());
            //add loading
            $card_display_element.html('---');
            $card_display_element.attr('data-value', '');
            $card_display_element.addClass('loading');
            //set hidden form
            $(this).closest('.popover').find("#task_priority").val($(this).attr('data-value'));
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });


        /**-------------------------------------------------------------
         * EDITING TASK VISIBILITY
         * ------------------------------------------------------------*/
        $(document).off('click', '.card-tasks-update-visibility-link').on('click', '.card-tasks-update-visibility-link', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //cart display element
            var $card_display_element = $("#card-task-client-visibility-text");
            //set current value text
            $(".popover-body").find("#current_task_client_visibility_text").val($card_display_element.html());
            //add loading
            $card_display_element.html('---');
            $card_display_element.attr('data-value', '');
            $card_display_element.addClass('loading');
            //set hidden form
            $(this).closest('.popover').find("#task_client_visibility").val($(this).attr('data-value'));
            $(this).closest('.popover').find("#current_task_client_visibility_text").val($(this).attr('data-text'));
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });


        /**-------------------------------------------------------------
         * EDITING TASK MILESTONE
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-tasks-update-milestone-button').on('click', '#card-tasks-update-milestone-button', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //get selected text
            var $select = $(".popover-body").find("#task_milestoneid");
            var selected_text = $select.find('option:selected').text();
            $("#card-task-milestone-title").html(selected_text);
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });


        /**-------------------------------------------------------------
         * EDITING LEAD NAME
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-lead-name').on('click', '#card-lead-name', function () {
            //update names in the form
            $(".popover-body").find("#lead_firstname").val($(document).find("#card-lead-firstname-containter").html());
            $(".popover-body").find("#lead_lastname").val($(document).find("#card-lead-lastname-containter").html());
        });
        $(document).off('click', '#card-leads-update-name-button').on('click', '#card-leads-update-name-button', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //reset current name
            $("#card-lead-firstname-containter").html('');
            $("#card-lead-lastname-containter").html('');
            //add loading
            $("#card-lead-element-container-name").addClass('loading');
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });

        /**-------------------------------------------------------------
         * EDITING LEAD VALUE
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-lead-value').on('click', '#card-lead-value', function () {
            $(".popover-body").find("#lead_value").val($(this).attr('data-value'));
        });
        $(document).off('click', '#card-leads-update-value-button').on('click', '#card-leads-update-value-button', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //reset data & add loading class
            var $card_display_element = $("#card-lead-value");
            $card_display_element.html('---');
            $card_display_element.attr('data-value', '');
            $card_display_element.addClass('loading');
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });



        /**-------------------------------------------------------------
         * EDITING LEAD STATUS
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-leads-update-status-button').on('click', '#card-leads-update-status-button', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //reset data & add loading class
            var $card_display_element = $("#card-lead-status-text");
            //current text value
            $(".popover-body").find("#current_lead_status_text").val($card_display_element.html());
            $card_display_element.html('---');
            $card_display_element.attr('data-value', '');
            $card_display_element.addClass('loading');
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });


        /**-------------------------------------------------------------
         * EDITING LEAD CATEGORY
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-leads-update-category-button').on('click', '#card-leads-update-category-button', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //reset data & add loading class
            var $card_display_element = $("#card-lead-category-text");
            //current text value
            $(".popover-body").find("#current_lead_category_text").val($card_display_element.html());
            $card_display_element.html('---');
            $card_display_element.attr('data-value', '');
            $card_display_element.addClass('loading');
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });


        /**-------------------------------------------------------------
         * EDITING LEAD PHONE
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-lead-phone').on('click', '#card-lead-phone', function () {
            var current_value = ($(this).html() == '---') ? '' : $(this).html();
            $(".popover-body").find("#lead_phone").val(current_value);
        });
        $(document).off('click', '#card-leads-update-phone-button').on('click', '#card-leads-update-phone-button', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //reset data & add loading class
            var $card_display_element = $("#card-lead-phone");
            $card_display_element.html('---');
            $card_display_element.attr('data-value', '');
            $card_display_element.addClass('loading');
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });


        /**-------------------------------------------------------------
         * EDITING LEAD EMAIL
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-lead-email').on('click', '#card-lead-email', function () {
            var current_value = ($(this).html() == '---') ? '' : $(this).html();
            $(".popover-body").find("#lead_email").val(current_value);
        });
        $(document).off('click', '#card-leads-update-email-button').on('click', '#card-leads-update-email-button', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //reset data & add loading class
            var $card_display_element = $("#card-lead-email");
            $card_display_element.html('---');
            $card_display_element.attr('data-value', '');
            $card_display_element.addClass('loading');
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });



        /**-------------------------------------------------------------
         * EDITING LEAD SOURCE
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-leads-update-source-button').on('click', '#card-leads-update-source-button', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //reset data & add loading class
            var $card_display_element = $("#card-lead-source-text");
            $card_display_element.html('---');
            $card_display_element.attr('data-value', '');
            $card_display_element.addClass('loading');
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });



        /**-------------------------------------------------------------
         * UPDATING ASSIGNED USERS
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-tasks-update-assigned').on('click', '#card-tasks-update-assigned', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //add loading class
            $("#task-assigned-container").html('');
            $("#task-assigned-container").addClass('loading-placeholder');
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });

        /**-------------------------------------------------------------
         * UPDATING ASSIGNED USERS
         * ------------------------------------------------------------*/
        $(document).off('click', '#card-leads-update-assigned').on('click', '#card-leads-update-assigned', function () {
            //update the buttons parent popover
            $(this).attr('data-form-id', $(this).closest('.popover').attr('id'));
            //add loading class
            $("#lead-assigned-container").html('');
            $("#lead-assigned-container").addClass('loading-placeholder');
            //close static popovers
            $('.js-card-settings-button-static').popover('hide');
            //send request
            nxAjaxUxRequest($(this));
        });


        /**-------------------------------------------------------------
         * FILE UPLOAD TOGGLE
         * ------------------------------------------------------------*/
        $(document).off('click', '#js-card-toggle-fileupload').on('click', '#js-card-toggle-fileupload', function () {
            $(document).find("#card-fileupload-container").toggle();
        });
    }



    /**-------------------------------------------------------------
     * FILE UPLOAD
     * ------------------------------------------------------------*/
    if ($("#card-attachments").length) {
        //get the url
        var upload_url = $("#card-attachments").attr('data-upload-url');
        //attache the files
        if ($("#card_fileupload").length) {
            $("#card_fileupload").dropzone({
                url: upload_url,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                init: function () {
                    this.on("error", function (file, message, xhr) {
                        //is there a message from backend [abort() response]
                        if (typeof xhr != 'undefined' && typeof xhr.response != 'undefined') {
                            var error = $.parseJSON(xhr.response);
                            if (typeof error === 'object' && typeof error.notification != 'undefined') {
                                var message = error.notification.value;
                            } else {
                                var message = NXLANG.generic_error;
                            }
                        }

                        //any other message
                        var message = (typeof message == 'undefined' || message == '' ||
                            typeof message == 'object') ? NXLANG.generic_error : message;

                        //error message
                        NX.notification({
                            type: 'error',
                            message: message
                        });
                        //remove the file
                        this.removeFile(file);
                    });
                },
                success: function (file, response) {
                    $("#card-fileupload-container").hide();
                    //get the priview box dom elemen
                    var $preview = $(file.previewElement);
                    //add to the list
                    $("#card-attachments-container").prepend(response.attachment);
                    //remove the file
                    this.removeFile(file);
                }
            });
        }
    }


    /**-------------------------------------------------------------
     * POLL TASK TIMER
     * ------------------------------------------------------------*/
    if ($("#cardModal").length) {
        function nxTimerTaskPolling() {
            if ($("#timerTaskPollingTrigger").length) {
                nxAjaxUxRequest($("#timerTaskPollingTrigger"));
            }
            setTimeout(nxTimerTaskPolling, 45000);
        };
        nxTimerTaskPolling();
    }
};


/**--------------------------------------------------------------------------------------
 * [AUTHENTICATON] 
 * @blade : task\modal.blade.php
 * @description: all login, signup, forgot password js
 * -------------------------------------------------------------------------------------*/
function NXAuthentication() {
    /*----------------------------------------------------------------
     * login  - form validation
     *--------------------------------------------------------------*/
    if ($("#reloginForm").length) {
        $("#reloginForm").validate({
            rules: {
                email: {
                    required: true,
                },
                password: {
                    required: true,
                },
            },
            submitHandler: function (form) {
                nxAjaxUxRequest($("#reloginModalButton"));
            }
        });
    }


    /*----------------------------------------------------------------
     * signup - form validation
     *--------------------------------------------------------------*/
    if ($("#signUpForm").length) {
        $("#signUpForm").validate({
            rules: {
                first_name: "required",
                last_name: "required",
                client_company_name: "required",
                email: "required",
                password: {
                    required: true,
                    minlength: 6,
                },
                password_confirmation: {
                    equalTo: "#password"
                },
            },
            submitHandler: function (form) {
                nxAjaxUxRequest($("#signupButton"));
            }
        });
    }


    /*----------------------------------------------------------------
     * reset password - form validation
     *---------------------------------------------------------------*/
    if ($("#resetPasswordForm").length) {
        $("#resetPasswordForm").validate({
            rules: {
                password: {
                    required: true,
                    minlength: 6,
                },
                password_confirmation: {
                    equalTo: "#password"
                },
            },
            submitHandler: function (form) {
                nxAjaxUxRequest($("#resetPasswordSubminButton"));
            }
        });
    }


    /*----------------------------------------------------------------
     * login - form validation
     *--------------------------------------------------------------*/
    if ($("#loginForm").length) {
        $("#loginForm").validate({
            rules: {
                email: "required",
                password: "required",
            },
            submitHandler: function (form) {
                nxAjaxUxRequest($("#loginSubmitButton"));
            }
        });
    }


    /*----------------------------------------------------------------
     * forgot password -  form validation
     *---------------------------------------------------------------*/
    if ($("#forgotPasswordForm").length) {
        $("#forgotPasswordForm").validate({
            rules: {
                email: "required",
            },
            submitHandler: function (form) {
                nxAjaxUxRequest($("#forgotSubmitButton"));
            }
        });
    }

    /*----------------------------------------------------------------
     * relogin - form validation
     *--------------------------------------------------------------*/
    if ($("#reloginForm").length) {
        $("#reloginForm").validate({
            rules: {
                email: {
                    required: true,
                },
                password: {
                    required: true,
                },
            },
            submitHandler: function (form) {
                nxAjaxUxRequest($("#reloginModalButton"));
            }
        });
    }
};
NXAuthentication();


/**--------------------------------------------------------------------------------------
 * [COMMENTS] 
 * @blade : comments\wrapper.blade.php
 * @description: show tinymce comment box
 * -------------------------------------------------------------------------------------*/
function NXPostGeneralComment() {

    //variable
    var unique_comment_id = $("#js-trigger-comments").attr('data-payload');

    //remove existing
    tinymce.remove('#editor-' + unique_comment_id);
    //initialize
    tinymce.init({
        selector: '#editor-' + unique_comment_id,
        mode: 'exact',
        theme: "modern",
        skin: 'light',
        branding: false,
        menubar: false,
        statusbar: false,
        plugins: [
            "advlist autolink lists link image preview code",
            "table paste autoresize"
        ],
        height: 200,
        toolbar: 'undo redo bold image link bullist numlist blockquote code',
        //autosave/update text area
        setup: function (editor) {
            editor.on('change', function () {
                editor.save();
            });
        }
    });
    //focus on the editor
    $(document).on('click', '#placeholder-container-' + unique_comment_id, function () {
        tinymce.get('editor-' + unique_comment_id).setContent('');
        tinymce.execCommand('mceFocus', true, 'editor-' + unique_comment_id);
    });
}


/**--------------------------------------------------------------------------------------
 * [COMMENTS] 
 * @blade : contacts\mdals\add-edit.blade.php
 * @description: validation for the add contact form
 * -------------------------------------------------------------------------------------*/
function NXContacts() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            first_name: "required",
            last_name: "required",
            email: "required",
            clientid: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}
function NXAddress() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            first_name: "required",
            last_name: "required",
            email: "required",
            clientid: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}
function NXAddressb() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            first_name: "required",
            last_name: "required",
            email: "required",
            clientid: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [ESTIMATE] 
 * @blade : estimates\components\modals\add-edit-inc.blade.php
 * @description: validation for add/edit estimates form
 * -------------------------------------------------------------------------------------*/
function NXEstimates() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            bill_date_add_edit: "required",
            bill_clientid: "required",
            bill_status: "required",
            bill_categoryid: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}

/**--------------------------------------------------------------------------------------
 * [EXPENSES] 
 * @blade : expenses\components\modals\add-edit-inc.blade.php
 * @description: validation for add/edit expenses form
 * -------------------------------------------------------------------------------------*/
function NXEstimates() {
    //variable
    var expense_modal_trigger_clients_project_list = $("#js-trigger-expenses").attr('data-payload');
    var expense_client_id = $("#js-trigger-expenses").attr('data-client-id');


    //file upload
    $("#fileupload_expense_receipt").dropzone({
        url: "/fileupload",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        init: function () {
            this.on("error", function (file, message, xhr) {

                //is there a message from backend [abort() response]
                if (typeof xhr != 'undefined' && typeof xhr.response != 'undefined') {
                    var error = $.parseJSON(xhr.response);
                    var message = error.notification.value;
                }

                //any other message
                var message = (typeof message == 'undefined' || message == '' ||
                    typeof message == 'object') ? NXLANG.generic_error : message;

                //error message
                NX.notification({
                    type: 'error',
                    message: message
                });
                //remove the file
                this.removeFile(file);
            });
        },
        success: function (file, response) {
            //get the priview box dom elemen
            var $preview = $(file.previewElement);
            //create a hidden form field for this file
            $preview.append('<input type="hidden" name="attachments[' + response.uniqueid +
                ']"  value="' + response.filename + '">');
        }
    });


    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            expense_description: "required",
            expense_date: "required",
            expense_amount: "required",
            expense_categoryid: "required"
        },
        submitHandler: function (form) {
            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });



    //create expense
    if (expense_modal_trigger_clients_project_list == 'show') {
        //client select element
        var $dropdown = $("#expense_clientid");

        //selected client
        var client_id = expense_client_id;

        // Construct my data to select
        var data = {
            "id": client_id
        };

        // Set the value
        $dropdown.val(client_id);

        // Change the select2 control to update it visually
        $dropdown.trigger("change");

        // Manually fire the event with my data
        $dropdown.trigger({
            type: 'select2:select',
            params: {
                data: data
            }
        });
    }
}

/**--------------------------------------------------------------------------------------
 * [CLIENT - UPLOAD LOGO]
 * @blade : clients\components\modals\update-logo.blade.php
 * @description: logo uploading inside client dashboard
 * -------------------------------------------------------------------------------------*/
function NXClientUploadLogo() {

    if ($("#js-trigger-clients-modal-upload-logo").length) {

        var client_id = $("#js-trigger-clients-modal-upload-logo").attr('data-payload');

        //upload client logo
        $("#fileupload_single_image").dropzone({
            url: "/uploadlogo",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            maxFiles: 1,
            maxFilesize: 2, // MB
            acceptedFiles: 'image/jpeg, image/png',
            thumbnailWidth: null,
            thumbnailHeight: null,
            init: function () {
                this.on("error", function (file, message, xhr) {

                    //is there a message from backend [abort() response]
                    if (typeof xhr != 'undefined' && typeof xhr.response != 'undefined') {
                        var error = $.parseJSON(xhr.response);
                        var message = error.notification.value;
                    }

                    //any other message
                    var message = (typeof message == 'undefined' || message == '' ||
                        typeof message == 'object') ? NXLANG.generic_error : message;

                    //error message
                    NX.notification({
                        type: 'error',
                        message: message
                    });
                    //remove the file
                    this.removeFile(file);
                });
            },
            success: function (file, response) {
                //get the priview box dom elemen
                var $preview = $(file.previewElement);
                //create a hidden form field for this file
                $preview.append('<input type="hidden" name="logo_filename"  value="' + response
                    .filename + '">');
                $preview.append('<input type="hidden" name="logo_directory"  value="' + response
                    .uniqueid + '">');
                $preview.append('<input type="hidden" name="client_id"  value="' + client_id +
                    '">');
            }
        });

        $("#commonModalForm").validate().destroy();
        $("#commonModalForm").validate({
            rules: {},
            submitHandler: function (form) {
                nxAjaxUxRequest($("#commonModalSubmitButton"));
            }
        });
    }
}


/**--------------------------------------------------------------------------------------
 * [FILES] 
 * @blade : files\components\modals\add-edit-inc.blade.php
 * @description: validation for add/edit expenses form
 * -------------------------------------------------------------------------------------*/
function NXFiles() {

    //uplaod files
    $("#fileupload_files").dropzone({
        url: "/fileupload",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        init: function () {
            this.on("error", function (file, message, xhr) {

                //is there a message from backend [abort() response]
                if (typeof xhr != 'undefined' && typeof xhr.response != 'undefined') {
                    var error = $.parseJSON(xhr.response);
                    if (typeof error === 'object' && typeof error.notification != 'undefined') {
                        var message = error.notification.value;
                    } else {
                        var message = NXLANG.generic_error;
                    }
                }

                //system generated errors (e.g. apache)
                if (typeof xhr != 'undefined' && typeof xhr.statusText != 'undefined') {
                    //file too large (php.ini settings)
                    if (xhr.statusText == 'Payload Too Large') {
                        var message = NXLANG.file_too_big;
                    }
                }

                //any other message
                var message = (typeof message == 'undefined' || message == '' ||
                    typeof message == 'object') ? NXLANG.generic_error : message;

                //error message
                NX.notification({
                    type: 'error',
                    message: message
                });
                //remove the file
                this.removeFile(file);
            });
        },
        success: function (file, response) {
            //get the priview box dom elemen
            var $preview = $(file.previewElement);
            //create a hidden form field for this file
            $preview.append('<input type="hidden" name="attachments[' + response.uniqueid +
                ']"  value="' + response.filename + '">');
        }
    });



    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {},
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [HOME PAGE - ADMIN] 
 * @blade : home\admin\wrapper.blade.php
 * @description: display dashboard widgets
 * -------------------------------------------------------------------------------------*/
function NXHomeAdmin() {

    //projects list scroll
    if ($("#dashboard-admin-events").length) {
        const ps = new PerfectScrollbar('#dashboard-admin-events', {
            wheelSpeed: 2,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
    }

    //leads chart
    if ($("#leadsWidget").length) {
        var chart = c3.generate({
            bindto: '#leadsWidget',
            data: {
                columns: NX.admin_home_c3_leads_data,
                type: 'donut',
                onclick: function (d, i) { },
                onmouseover: function (d, i) { },
                onmouseout: function (d, i) { }
            },
            donut: {
                label: {
                    show: false
                },
                title: NX.admin_home_c3_leads_title,
                width: 20,

            },

            legend: {
                hide: true
            },
            color: {
                pattern: NX.admin_home_c3_leads_colors
            }
        });
    }



    //income vs expenses
    if ($("#admin-dhasboard-income-vs-expenses").length) {
        var chart = new Chartist.Line('.incomeexpenses', {
            labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
            series: [
                NX.admin_home_chart_income,
                NX.admin_home_chart_expenses
            ]
        }, {
            lineSmooth: Chartist.Interpolation.simple({
                divisor: 2
            }),
            showArea: true,
            low: 0,
            fullWidth: true,
            plugins: [
                Chartist.plugins.tooltip()
            ],

        });

        chart.on('draw', function (ctx) {
            if (ctx.type === 'area') {
                ctx.element.attr({
                    x1: ctx.x1 + 0.001
                });
            }
        });
        chart.on('created', function (ctx) {
            var defs = ctx.svg.elem('defs');
            defs.elem('linearGradient', {
                id: 'gradient',
                x1: 0,
                y1: 1,
                x2: 0,
                y2: 0
            }).elem('stop', {
                offset: 0,
                'stop-color': 'rgba(255, 255, 255, 1)'
            }).parent().elem('stop', {
                offset: 1,
                'stop-color': 'rgba(36, 210, 181, 1)'
            });
        });
        var chart = [chart];
    }
}
if ($("#js-trigger-home-admin-wrapper").length) {
    NXHomeAdmin();
}


/**--------------------------------------------------------------------------------------
 * [HOME PAGE - TEAM] 
 * @blade : home\team\wrapper.blade.php
 * @description: display dashboard widgets
 * -------------------------------------------------------------------------------------*/
function NXHomeTeam() {
    //perfect scroll
    if ($("#dashboard-client-projects").length) {
        const ps2 = new PerfectScrollbar('#dashboard-client-projects', {
            wheelSpeed: 2,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
    }


    //perfect scroll
    if ($("#dashboard-client-events").length) {
        const ps = new PerfectScrollbar('#dashboard-client-events', {
            wheelSpeed: 2,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
    }
}
if ($("#js-trigger-home-team-wrapper").length) {
    NXHomeTeam();
}


/**--------------------------------------------------------------------------------------
 * [HOME PAGE - CLIENT] 
 * @blade : home\team\wrapper.blade.php
 * @description: display dashboard widgets
 * -------------------------------------------------------------------------------------*/
function NXHomeTeam() {
    //perfect scroll
    if ($("#dashboard-client-projects").length) {
        const ps2 = new PerfectScrollbar('#dashboard-client-projects', {
            wheelSpeed: 2,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
    }


    //perfect scroll
    if ($("#dashboard-client-events").length) {
        const ps = new PerfectScrollbar('#dashboard-client-events', {
            wheelSpeed: 2,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
    }
}
if ($("#js-trigger-home-team-wrapper").length) {
    NXHomeTeam();
}



/**--------------------------------------------------------------------------------------
 * [HOME PAGE - CLIENT] 
 * @blade : home\client\wrapper.blade.php
 * @description: display dashboard widgets
 * -------------------------------------------------------------------------------------*/
function NXHomeClient() {
    //perfect scroll
    if ($("#dashboard-client-projects").length) {
        const ps2 = new PerfectScrollbar('#dashboard-client-projects', {
            wheelSpeed: 2,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
    }


    //perfect scroll
    if ($("#dashboard-client-events").length) {
        const ps = new PerfectScrollbar('#dashboard-client-events', {
            wheelSpeed: 2,
            wheelPropagation: true,
            minScrollbarLength: 20
        });
    }
}
if ($("#js-trigger-home-team-wrapper").length) {
    NXHomeClient();
}



/**--------------------------------------------------------------------------------------
 * [INVOICE - CLONE] 
 * @blade : invoices\components\modals\clone.blade.php
 * @description: validation for cloning an invoice
 * -------------------------------------------------------------------------------------*/
function NXInvoiceClone() {
    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            bill_clientid: "required",
            bill_due_date: "required",
            bill_categoryid: "required",
            bill_date: "required",
        },
        submitHandler: function (form) {
            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [INVOICE - RECURRING] 
 * @blade : invoices\components\modals\recurring-settings.blade.php
 * @description: validation for recurring an invoice
 * -------------------------------------------------------------------------------------*/
function NXInvoiceRecurring() {
    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            bill_recurring_next: "required",
            bill_recurring_duration: "required",
            bill_recurring_period: "required",
            bill_recurring_cycles: "required",
        },
        submitHandler: function (form) {
            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [INVOICE - ADD] 
 * @blade : invoices\components\modals\add-edit-inc.blade.php
 * @description: validation for creating an invoice
 * -------------------------------------------------------------------------------------*/
// function NXInvoiceCreate() {
//     //validation
//     $("#commonModalForm").validate().destroy();
//     $("#commonModalForm").validate({
//         rules: {
//             bill_due_date_add_edit: "required",
//             bill_categoryid: "required",
//             bill_date_add_edit: "required",
//         },
//         submitHandler: function (form) {
//             //ajax form, so initiate ajax request here
//             nxAjaxUxRequest($("#commonModalSubmitButton"));
//         }
//     });
// }

function NXInvoiceCreate() {
initParaDynamicSystem(); 
    // INIT validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            bill_due_date_add_edit: "required",
            bill_categoryid: "required",
            bill_date_add_edit: "required",
        },
        submitHandler: function () {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });

    /** LOAD PRODUCT LISTS (FROM BACKEND JSON IN VIEW) **/
    window.PRODUCTS = window.PRODUCTS || [];
    window.GST = window.GST || [];

    /** INIT PRODUCT MANAGER **/
    // window.rows_invoice = [];
     window.rows_invoice = window.invoice_items || [];
    window.NXInvoiceProductManage();

    /** SALEORDER CHANGE EVENT **/
    $(document).off('change', '#saleorder_id').on('change', '#saleorder_id', function () {
        const saleorderId = $(this).val();
        if (!saleorderId) return;

        let url = `/invoice/saleorder/${saleorderId}/items`;

        $.get(url).done(function (res) {
window.invoice_gst_type = res.gst_type || "cgst_sgst"; 
            window.rows_invoice = (res.items || []).map(p => ({
                product_id: p.product_id,
                product_name: p.product_name,
                uom: p.uom,
                price: parseFloat(p.unit_price) || 0,
                qty: parseFloat(p.quantity) || 1,
                gst: parseFloat(p.gst_percent) || 0,
                
                unit_gst: 0,
                unit_total: 0,
                row_total: 0
            }));

            window.NXInvoiceProductManage();

        });
    });
}
// CLIENT CHANGE EVENT (priority: after saleorder)
$(document).off('change', '#bill_clientid_quox').on('change', '#bill_clientid_quox', function () {

    // If saleorder selected → ignore client GST
    if ($("#saleorder_id").val()) return;

    let client_id = $(this).val();
    if (!client_id) return;

    $.get('/invoice/get-gst-type', {
        client_id: client_id,
        project_id: null
    }).done(function (res) {
        window.invoice_gst_type = res.gst_type;
        window.updateFooterInvoice();
    });

});


// PROJECT CHANGE EVENT (priority: lowest)
$(document).off('change', '#project_id').on('change', '#project_id', function () {

    // If saleorder selected → ignore project GST
    if ($("#saleorder_id").val()) return;

    // If client selected → ignore project GST
    if ($("#bill_clientid_quox").val()) return;

    let project_id = $(this).val();
    if (!project_id) return;

    $.get('/invoice/get-gst-type', {
        client_id: null,
        project_id: project_id
    }).done(function (res) {
        window.invoice_gst_type = res.gst_type;
        window.updateFooterInvoice();
    });

});

window.NXInvoiceProductManage = function () {

    if (!window.rows_invoice) window.rows_invoice = [];

    function recalcRow(r) {
        r.unit_gst = (r.price * r.gst) / 100;
        r.unit_total = r.price + r.unit_gst;
        r.row_total = r.unit_total * r.qty;
    }

    // window.updateFooterInvoice = function () {
    //     let totalGst = 0;
    //     let grand = 0;

    //     window.rows_invoice.forEach(r => {
    //         recalcRow(r);
    //         totalGst += r.unit_gst * r.qty;
    //         grand += r.row_total;
    //     });

    //     $("#cgst_row_i,#sgst_row_i,#igst_row_i").hide();

    //     /** GST SPLIT (FINAL LOGIC WILL BE ADDED LATER BASED ON gst_type) **/
    //     if (totalGst > 0) {

    //         let companyState = window.INV_COMPANY_STATE || "";
    //         let clientState  = window.INV_CLIENT_STATE || "";

    //         if (companyState.toLowerCase() === clientState.toLowerCase()) {
    //             let half = totalGst / 2;
    //             $("#cgst_row_i,#sgst_row_i").show();
    //             $("#cgst_amount_i").val(half.toFixed(2));
    //             $("#sgst_amount_i").val(half.toFixed(2));
    //         } else {
    //             $("#igst_row_i").show();
    //             $("#igst_amount_i").val(totalGst.toFixed(2));
    //         }
    //     }

    //     $("#grand_total_i").val(grand.toFixed(2));
    //     $("#products_json_i").val(JSON.stringify(window.rows_invoice));
    // };
window.updateFooterInvoice = function () {
    let totalGst = 0;
    let grand = 0;

    window.rows_invoice.forEach(r => {
        recalcRow(r);
        totalGst += r.unit_gst * r.qty;
        grand += r.row_total;
    });

    $("#cgst_row_i,#sgst_row_i,#igst_row_i").hide();

    // FINAL GST LOGIC BASED ON SALEORDER GST TYPE
    if (totalGst > 0) {

        if (window.invoice_gst_type === "IGST") {

            // IGST ONLY
            $("#igst_row_i").show();
            $("#igst_amount_i").val(totalGst.toFixed(2));

        } else {

            // CGST + SGST
            const half = totalGst / 2;
            $("#cgst_row_i,#sgst_row_i").show();
            $("#cgst_amount_i").val(half.toFixed(2));
            $("#sgst_amount_i").val(half.toFixed(2));
        }
    }

    $("#grand_total_i").val(grand.toFixed(2));
    $("#products_json_i").val(JSON.stringify(window.rows_invoice));
};

    function render() {
        let tbody = $("#products_tbody_i");
        tbody.empty();

        if (!window.rows_invoice.length) {
            tbody.html(`<tr><td colspan="7" class="text-center">No products</td></tr>`);
            updateFooterInvoice();
            return;
        }

        window.rows_invoice.forEach((r, i) => {
            recalcRow(r);

            tbody.append(`
                <tr data-index="${i}">
                    <td>
                        <select class="form-control form-control-sm product-select-i" data-index="${i}">
                            <option value="">Select</option>
                            ${
                                (window.PRODUCTS || []).map(p => `
                                <option value="${p.product_id}"
                                    data-name="${p.product_name}"
                                    data-uom="${p.std_uom}"
                                    data-price="${p.sell_p}"
                                    ${p.product_id == r.product_id ? "selected" : ""}>
                                    ${p.product_name}
                                </option>`).join('')
                            }
                        </select>
                    </td>

                    <td><input type="text" class="form-control form-control-sm uom-input-i" data-index="${i}" value="${r.uom}"></td>
                    <td><input type="number" class="form-control form-control-sm price-i" data-index="${i}" value="${r.price}"></td>

                    <td>
                        <select class="form-control form-control-sm gst-i" data-index="${i}">
                            <option value="0">0%</option>
                            ${
                                (window.GST || []).map(g => `
                                <option value="${g.gst}" ${g.gst == r.gst ? "selected" : ""}>
                                    ${g.gst}%
                                </option>`).join('')
                            }
                        </select>
                    </td>

                    <td><input type="number" class="form-control form-control-sm qty-i" data-index="${i}" value="${r.qty}"></td>

                    <td class="row-total-i">${r.row_total.toFixed(2)}</td>

                    <td><button type="button" class="btn btn-danger btn-sm del-i" data-index="${i}">✖</button></td>
                </tr>
            `);
        });

        updateFooterInvoice();
    }

    function updateRow(i) {
        let r = window.rows_invoice[i];
        let tr = $(`#products_tbody_i tr[data-index="${i}"]`);

        recalcRow(r);

        tr.find(".row-total-i").text(r.row_total.toFixed(2));
        updateFooterInvoice();
    }

    // EVENTS
    $("#addProductRow_i").off().on("click", function () {
        window.rows_invoice.push({
            product_id: "",
            product_name: "",
            uom: "",
            price: 0,
            qty: 1,
            gst: 0,
            unit_gst: 0,
            unit_total: 0,
            row_total: 0
        });
        render();
    });

    $(document).off("change", ".product-select-i").on("change", ".product-select-i", function () {
        let i = $(this).data("index");
        let o = $("option:selected", this);

        let r = window.rows_invoice[i];
        r.product_id = o.val();
        r.product_name = o.data("name");
        r.uom = o.data("uom");
        r.price = parseFloat(o.data("price")) || 0;

        updateRow(i);
    });

    $(document).off("input", ".uom-input-i").on("input", ".uom-input-i", function () {
        let i = $(this).data("index");
        window.rows_invoice[i].uom = $(this).val();
        updateRow(i);
    });

    $(document).off("input", ".price-i,.qty-i").on("input", ".price-i,.qty-i", function () {
        let i = $(this).data("index");
        let r = window.rows_invoice[i];
        let tr = $(this).closest("tr");

        r.price = parseFloat(tr.find(".price-i").val()) || 0;
        r.qty   = parseFloat(tr.find(".qty-i").val()) || 0;

        updateRow(i);
    });

    $(document).off("change", ".gst-i").on("change", ".gst-i", function () {
        let i = $(this).data("index");
        window.rows_invoice[i].gst = parseFloat($(this).val()) || 0;
        updateRow(i);
    });

    $(document).off("click", ".del-i").on("click", ".del-i", function () {
        let i = $(this).data("index");
        window.rows_invoice.splice(i, 1);
        render();
    });

    render();
};

/**--------------------------------------------------------------------------------------
 * [ITEMS - ADD - EDIT] 
 * @blade : items\components\modals\add-edit-inc.blade.php
 * @description: validation for creating a product
 * -------------------------------------------------------------------------------------*/
function NXItemCreate() {
    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            item_description: "required",
            item_categoryid: "required",
            item_unit: "required",
            item_rate: "required"
        },
        submitHandler: function (form) {

            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}



/**--------------------------------------------------------------------------------------
 * [KB ARTICLE - CREATE] 
 * @description: validation for creating an article
 * -------------------------------------------------------------------------------------*/
function NXArticleCreate() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            knowledgebase_title: "required",
        },
        submitHandler: function (form) {
            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}

/**----------------pratap function----------------*/

//====================================Quotation JS Starts========================================//
/**
 * ===========================================================
 * 1️⃣ GLOBAL SAFE DEFAULTS (before initialization)
 * ===========================================================
 */
window.NXProductReset = function () {
    console.warn("NXProductReset called early — waiting for NXSaleorderProductManage init");
};

window.NXAddProductFromQuotation = function () {
    console.warn("NXAddProductFromQuotation called early — waiting for NXSaleorderProductManage init");
};


/**
 * ===========================================================
 * 2️⃣ PRODUCT MANAGER — MUST LOAD BEFORE NXSaleorderCreate
 * ===========================================================
 */

//------------------------------------test----///////////////////////////////////////

// window.NXSaleorderProductManage = function () {

//     let productCart = [];

//     // ==========================
//     // RESET
//     // ==========================
//     window.NXProductReset = function () {
//         productCart = [];
//         renderTable();
//         syncJSON();
//         calculateTotals();
//     };

//     // ==========================
//     // LOAD FROM QUOTATION (CREATE)
//     // ==========================
//     window.NXAddProductFromQuotation = function (p) {
//         productCart.push({
//             product_id: p.product_id,
//             product_name: p.product_name,
//             description: p.description,
//             uom: p.uom,
//             unit_price: parseFloat(p.unit_price),
//             qty: parseInt(p.qty),
//             total: parseFloat(p.total)
//         });

//         renderTable();
//         syncJSON();
//         calculateTotals();
//     };

//     // ==========================
//     // PRODUCT SELECT
//     // ==========================
//     $(document).off('change', '#product_select').on('change', '#product_select', function () {
//         let s = $('option:selected', this);
//         if (!s.val()) return;

//         productCart.push({
//             product_id: s.val(),
//             product_name: s.data('name'),
//             description: s.data('desc'),
//             uom: s.data('uom'),
//             unit_price: parseFloat(s.data('price')),
//             qty: 1,
//             total: parseFloat(s.data('price'))
//         });

//         $(this).val('');
//         renderTable();
//         syncJSON();
//         calculateTotals();
//     });

//     // ==========================
//     // QTY CHANGE
//     // ==========================
//     $(document).off('input', '.qty-input').on('input', '.qty-input', function () {
//         let i = $(this).data('index');
//         let q = parseInt($(this).val()) || 1;

//         productCart[i].qty = q;
//         productCart[i].total = q * productCart[i].unit_price;

//         renderTable();
//         syncJSON();
//         calculateTotals();
//     });

//     // ==========================
//     // DELETE PRODUCT
//     // ==========================
//     $(document).off('click', '.delete-product').on('click', '.delete-product', function () {

//         let index = $(this).data('index');

//         $("#deleteModalTitle").text("Delete product");
//         $("#deleteModalMessage").text("Are you sure you want to remove this product?");
//         $("#deleteBillingModal").show();

//         $('#deleteBillingConfirm').off('click').on('click', function () {
//             productCart.splice(index, 1);
//             renderTable();
//             syncJSON();
//             calculateTotals();
//             $("#deleteBillingModal").hide();
//         });
//     });


//     // ==========================
//     // RENDER TABLE
//     // ==========================
//     function renderTable() {
//         let tbody = $('#products_table tbody');
//         tbody.html('');

//         if (!productCart.length) {
//             tbody.html(`<tr><td colspan="7" class="text-center">No products added</td></tr>`);
//             return;
//         }

//         productCart.forEach((p, i) => {
//             tbody.append(`
//                 <tr>
//                     <td>${p.product_name}</td>
//                     <td>${p.description}</td>
//                     <td>${p.uom}</td>
//                     <td>${p.unit_price}</td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm qty-input"
//                                value="${p.qty}" data-index="${i}">
//                     </td>
//                     <td>${p.total.toFixed(2)}</td>
//                     <td>
//                         <button type="button" class="btn btn-danger btn-sm delete-product" data-index="${i}">✖</button>
//                     </td>
//                 </tr>
//             `);
//         });
//     }

//     // ==========================
//     // TOTAL CALCULATION (FIXED)
//     // ==========================
//     function calculateTotals() {
//         let subTotal = productCart.reduce((s, p) => s + p.total, 0);

//         $('#grand_total').val(subTotal.toFixed(2));
//         $('#invoice_subtotal').val(subTotal.toFixed(2));

//         let gstAmount = 0;
//         if ($('#gst_enabled').is(':checked')) {
//             let percent = parseFloat($('#gst_percent').val()) || 0;
//             gstAmount = (subTotal * percent) / 100;
//             $('#gst_box').show();
//         } else {
//             $('#gst_box').hide();
//         }

//         $('#invoice_gst_amount').val(gstAmount.toFixed(2));
//         $('#invoice_amount').val((subTotal + gstAmount).toFixed(2));
//     }

//     // ==========================
//     // GST EVENTS
//     // ==========================
//     $(document).off('change', '#gst_enabled').on('change', '#gst_enabled', calculateTotals);
//     $(document).off('input', '#gst_percent').on('input', '#gst_percent', calculateTotals);

//     // ==========================
//     // STORE JSON
//     // ==========================
//     function syncJSON() {
//         $('#products_json').val(JSON.stringify(productCart));
//     }

//     // ==========================
//     // AUTO LOAD QUOTATION PRODUCTS (CREATE INVOICE)
//     // ==========================
//     if (
//         $('#modal_type').val() === 'invoice' &&
//         $('#invoice_id_modal').val() == 0 &&      // CREATE mode
//         typeof window.quotationProducts === 'undefined'
//     ) {
//         $('#product_select option').each(function () {
//             let opt = $(this);
//             if (!opt.val()) return;

//             let price = parseFloat(opt.data('price')) || 0;

//             productCart.push({
//                 product_id: opt.val(),
//                 product_name: opt.data('name'),
//                 description: opt.data('desc'),
//                 uom: opt.data('uom'),
//                 unit_price: price,
//                 qty: 1,
//                 total: price
//             });
//         });

//         renderTable();
//         syncJSON();
//         calculateTotals();
//     }

//     // ==========================
//     // LOAD INVOICE EDIT DATA
//     // ==========================
//     (function loadInvoiceEditData() {

//         if ($('#__invoice_is_edit').val() !== '1') return;

//         // ----- Restore select fields -----
//         $('#payment_term').val($('#__invoice_terms').val());
//         $('#bill_status').val($('#__invoice_status').val());

//         // ----- Restore GST -----
//         let gstAmount = parseFloat($('#__invoice_gst_amount').val()) || 0;
//         if (gstAmount > 0) {
//             $('#gst_enabled').prop('checked', true);
//             $('#gst_box').show();
//         }

//         // ----- Restore products -----
//         let raw = $('#__invoice_items_json').val();
//         if (!raw) return;

//         let items = JSON.parse(raw);

//         productCart = []; // reset
//         items.forEach(p => {
//             productCart.push(p);
//         });

//         renderTable();
//         syncJSON();
//         calculateTotals();

//     })();

// };

//the new comment old for qutation
// window.NXQuotationProductManage = function () {

//     let rows = [];

//     function newRow() {
//         return {
//             product_id: '',
//             product_name: '',
//             uom: '',
//             price: 0,
//             qty: 1,
//             gst: 0,
//             unit_gst: 0,
//             unit_total: 0,
//             row_total: 0
//         };
//     }

//     function recalcRow(r) {
//         r.unit_gst = (r.price * r.gst) / 100;
//         r.unit_total = r.price + r.unit_gst;
//         r.row_total = r.unit_total * r.qty;
//     }

//     function render() {
//         let tbody = $('#products_table tbody');
//         tbody.empty();

//         if (!rows.length) {
//             tbody.html('<tr><td colspan="7" class="text-center">No products added</td></tr>');
//             updateFooter();
//             return;
//         }

//         rows.forEach((r, i) => {
//             recalcRow(r);

//             tbody.append(`
//                 <tr>
//                     <td>
//                         <select class="form-control form-control-sm product-select" data-index="${i}">
//                             <option value="">Select</option>
//                             ${window.PRODUCTS.map(p => `
//                                 <option value="${p.product_id}"
//                                     data-name="${p.product_name}"
//                                     data-uom="${p.std_uom}"
//                                     data-price="${p.sell_p}"
//                                     ${p.product_id == r.product_id ? 'selected' : ''}>
//                                     ${p.product_name}
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>${r.uom}</td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm price"
//                                data-index="${i}" value="${r.price}">
//                     </td>
//                     <td>
//                         <select class="form-control form-control-sm gst" data-index="${i}">
//                             <option value="0">0%</option>
//                             ${window.GST.map(g => `
//                                 <option value="${g.gst}" ${g.gst == r.gst ? 'selected' : ''}>
//                                     ${g.gst}%
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm qty"
//                                data-index="${i}" value="${r.qty}">
//                     </td>
//                     <td>${r.row_total.toFixed(2)}</td>
//                     <td>
//                         <button class="btn btn-sm btn-danger del" data-index="${i}">✖</button>
//                     </td>
//                 </tr>
//             `);
//         });

//         updateFooter();
//     }


//     window.SO_COMPANY_STATE = null;
//     window.SO_CLIENT_STATE = null;
//     window.SO_STATES_READY = false;

//     function updateFooter() {

//         let totalGst = 0;
//         let grandTotal = 0;

//         rows.forEach(r => {
//             totalGst += r.gst * r.qty;
//             grandTotal += r.row_total;
//         });

//         // normalize states
//         let cState = (window.SO_COMPANY_STATE || '').toLowerCase();
//         let uState = (window.SO_CLIENT_STATE || '').toLowerCase();

//         let sameState = cState && uState && cState === uState;

//         // RESET UI FIRST (important)
//         $('#cgst_row, #sgst_row, #igst_row').hide();
//         $('#cgst_amount, #sgst_amount, #igst_amount').val('');
//         $('#cgst_percent, #sgst_percent, #igst_percent').text('');

//         if (totalGst > 0) {

//             if (sameState) {
//                 // ✅ CGST + SGST
//                 let half = totalGst / 2;

//                 $('#cgst_row, #sgst_row').show();
//                 $('#igst_row').hide();

//                 $('#cgst_amount').val(half.toFixed(2));
//                 $('#sgst_amount').val(half.toFixed(2));

//                 $('#cgst_percent').text('(½ GST)');
//                 $('#sgst_percent').text('(½ GST)');

//             } else {
//                 // ✅ IGST
//                 $('#igst_row').show();
//                 $('#cgst_row, #sgst_row').hide();

//                 $('#igst_amount').val(totalGst.toFixed(2));
//                 $('#igst_percent').text('(Full GST)');
//             }
//         }

//         $('#grand_total').val(grandTotal.toFixed(2));
//         $('#quotationAmountQuox').val(grandTotal.toFixed(2));

//         $('#products_json').val(JSON.stringify(rows));
//     }

//     $('#addProductRow').off().on('click', function () {
//         rows.push(newRow());
//         render();
//     });

//     // PRODUCT SELECT
//     $(document).off('change', '.product-select').on('change', '.product-select', function () {
//         let i = $(this).data('index');
//         let o = $('option:selected', this);

//         rows[i].product_id = o.val();
//         rows[i].product_name = o.data('name');
//         rows[i].uom = o.data('uom');
//         rows[i].price = parseFloat(o.data('price')) || 0;

//         render();
//     });

//     // PRICE / QTY CHANGE
//     $(document).off('input', '.qty, .price').on('input', '.qty, .price', function () {
//         let i = $(this).data('index');
//         rows[i].qty = parseFloat($(this).closest('tr').find('.qty').val()) || 1;
//         rows[i].price = parseFloat($(this).closest('tr').find('.price').val()) || 0;
//         render();
//     });

//     // GST CHANGE
//     $(document).off('change', '.gst').on('change', '.gst', function () {
//         let i = $(this).data('index');
//         rows[i].gst = parseFloat($(this).val()) || 0;
//         render();
//     });

//     // DELETE
//     $(document).off('click', '.del').on('click', '.del', function () {
//         rows.splice($(this).data('index'), 1);
//         render();
//     });

//     function loadAddressDetails() {

//         let companyId = $('#company_id').val() || 0;
//         let clientId = $('#bill_clientid').val() || 0;

//         // call API even if one is missing
//         $.get("/quo/address-details", {
//             company_id: companyId,
//             client_id: clientId
//         }, function (res) {

//             // --- Company ---
//             if (res.company) {
//                 $('#company_address_box')
//                     .html(`<b>Address:</b> ${res.company.address_1}, 
//                         <b>City:</b> ${res.company.city}, 
//                         <b>State:</b> ${res.company.state}`)
//                     .show();

//                 window.SO_COMPANY_STATE = res.company.state?.trim() || '';
//             }

//             // --- Client ---
//             if (res.client) {
//                 $('#customer_address_box')
//                     .html(`<b>Address:</b> ${res.client.address}, 
//                         <b>City:</b> ${res.client.city}, 
//                         <b>State:</b> ${res.client.state}`)
//                     .show();

//                 window.SO_CLIENT_STATE = res.client.state?.trim() || '';
//             }

//             // 🔥 ALWAYS re-evaluate GST UI after state update
//             updateFooter();
//         });
//     }

//     // trigger on BOTH
//     $(document).on('change', '#company_id', loadAddressDetails);
//     $(document).on('change', '#bill_clientid', loadAddressDetails);

//     render();
// };
// window.NXQuotationProductManage = function () {

//     let rows = [];

//     function newRow() {
//         return {
//             product_id: '',
//             product_name: '',
//             uom: '',
//             price: 0,
//             qty: 1,
//             gst: 0,          // GST %
//             unit_gst: 0,     // per unit GST
//             unit_total: 0,   // per unit total incl GST
//             row_total: 0     // qty * unit_total
//         };
//     }

//     function recalcRow(r) {
//         r.unit_gst = (r.price * r.gst) / 100;
//         r.unit_total = r.price + r.unit_gst;
//         r.row_total = r.unit_total * r.qty;
//     }

//     function render() {
//         let tbody = $('#products_table tbody');
//         tbody.empty();

//         if (!rows.length) {
//             tbody.html('<tr><td colspan="7" class="text-center">No products added</td></tr>');
//             updateFooter();
//             return;
//         }

//         rows.forEach((r, i) => {
//             recalcRow(r);

//             tbody.append(`
//                 <tr>
//                     <td>
//                         <select class="form-control form-control-sm product-select" data-index="${i}">
//                             <option value="">Select</option>
//                             ${window.PRODUCTS.map(p => `
//                                 <option value="${p.product_id}"
//                                     data-name="${p.product_name}"
//                                     data-uom="${p.std_uom}"
//                                     data-price="${p.sell_p}"
//                                     ${p.product_id == r.product_id ? 'selected' : ''}>
//                                     ${p.product_name}
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>${r.uom}</td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm price"
//                                data-index="${i}" value="${r.price}">
//                     </td>
//                     <td>
//                         <select class="form-control form-control-sm gst" data-index="${i}">
//                             <option value="0">0%</option>
//                             ${window.GST.map(g => `
//                                 <option value="${g.gst}" ${g.gst == r.gst ? 'selected' : ''}>
//                                     ${g.gst}%
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm qty"
//                                data-index="${i}" value="${r.qty}">
//                     </td>
//                     <td>${r.row_total.toFixed(2)}</td>
//                     <td>
//                         <button class="btn btn-sm btn-danger del" data-index="${i}">✖</button>
//                     </td>
//                 </tr>
//             `);
//         });

//         updateFooter();
//     }

//     window.SO_COMPANY_STATE = null;
//     window.SO_CLIENT_STATE = null;
//     window.SO_STATES_READY = false;

//     function updateFooter() {
//         let totalGstAmount = 0;
//         let grandTotal = 0;

//         rows.forEach(r => {
//             recalcRow(r);
//             totalGstAmount += r.unit_gst * r.qty;
//             grandTotal += r.row_total;
//         });

//         let cState = (window.SO_COMPANY_STATE || '').toLowerCase();
//         let uState = (window.SO_CLIENT_STATE || '').toLowerCase();
//         let sameState = cState && uState && cState === uState;

//         $('#cgst_row, #sgst_row, #igst_row').hide();
//         $('#cgst_amount, #sgst_amount, #igst_amount').val('');
//         $('#cgst_percent, #sgst_percent, #igst_percent').text('');

//         if (totalGstAmount > 0) {
//             if (sameState) {
//                 let half = totalGstAmount / 2;
//                 $('#cgst_row, #sgst_row').show();
//                 $('#igst_row').hide();
//                 $('#cgst_amount').val(half.toFixed(2));
//                 $('#sgst_amount').val(half.toFixed(2));
//                 $('#cgst_percent').text('(½ GST)');
//                 $('#sgst_percent').text('(½ GST)');
//             } else {
//                 $('#igst_row').show();
//                 $('#cgst_row, #sgst_row').hide();
//                 $('#igst_amount').val(totalGstAmount.toFixed(2));
//                 $('#igst_percent').text('(Full GST)');
//             }
//         }

//         $('#grand_total').val(grandTotal.toFixed(2));
//         $('#quotationAmountQuox').val(grandTotal.toFixed(2));
//         $('#products_json').val(JSON.stringify(rows));
//     }

//     $('#addProductRow').off().on('click', function () {
//         rows.push(newRow());
//         render();
//     });

//     // PRODUCT SELECT
//     $(document).off('change', '.product-select').on('change', '.product-select', function () {
//         let i = $(this).data('index');
//         let o = $('option:selected', this);

//         rows[i].product_id = o.val();
//         rows[i].product_name = o.data('name');
//         rows[i].uom = o.data('uom');
//         rows[i].price = parseFloat(o.data('price')) || 0;

//         // only update row UI
//         recalcRow(rows[i]);
//         let $tr = $(this).closest('tr');
//         $tr.find('td').eq(1).text(rows[i].uom);
//         $tr.find('.price').val(rows[i].price);
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//         updateFooter();
//     });

//     // PRICE / QTY CHANGE (cursor + scroll preserved)
//     $(document).off('input', '.qty, .price').on('input', '.qty, .price', function () {
//         let $input = $(this);
//         let i = $input.data('index');
//         let $tr = $input.closest('tr');
//         let cursorPos = $input[0].selectionStart;

//         rows[i].qty = parseFloat($tr.find('.qty').val()) || 1;
//         rows[i].price = parseFloat($tr.find('.price').val()) || 0;
//         recalcRow(rows[i]);

//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
//         updateFooter();

//         $input[0].setSelectionRange(cursorPos, cursorPos);
//     });

//     // GST CHANGE
//     $(document).off('change', '.gst').on('change', '.gst', function () {
//         let i = $(this).data('index');
//         let $tr = $(this).closest('tr');
//         rows[i].gst = parseFloat($(this).val()) || 0;
//         recalcRow(rows[i]);
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
//         updateFooter();
//     });

//     // DELETE
//     $(document).off('click', '.del').on('click', '.del', function () {
//         rows.splice($(this).data('index'), 1);
//         render();
//     });

//     function loadAddressDetails() {
//         let companyId = $('#company_id').val() || 0;
//         let clientId = $('#bill_clientid').val() || 0;

//         $.get("/quo/address-details", { company_id: companyId, client_id: clientId }, function (res) {
//             if (res.company) {
//                 $('#company_address_box').html(`<b>Address:</b> ${res.company.address_1}, <b>City:</b> ${res.company.city}, <b>State:</b> ${res.company.state}`).show();
//                 window.SO_COMPANY_STATE = res.company.state?.trim() || '';
//             }
//             if (res.client) {
//                 $('#customer_address_box').html(`<b>Address:</b> ${res.client.address}, <b>City:</b> ${res.client.city}, <b>State:</b> ${res.client.state}`).show();
//                 window.SO_CLIENT_STATE = res.client.state?.trim() || '';
//             }
//             updateFooter();
//         });
//     }

//     $(document).on('change', '#company_id', loadAddressDetails);
//     $(document).on('change', '#bill_clientid', loadAddressDetails);

//     render();
// };

// window.NXQuotationProductManage = function () {

//     let rows = [];

//     function newRow() {
//         return {
//             product_id: '',
//             product_name: '',
//             uom: '',
//             price: 0,
//             qty: 1,
//             gst: 0,          // GST %
//             unit_gst: 0,     // per unit GST
//             unit_total: 0,   // per unit total incl GST
//             row_total: 0     // qty * unit_total
//         };
//     }

//     function recalcRow(r) {
//         r.unit_gst = (r.price * r.gst) / 100;
//         r.unit_total = r.price + r.unit_gst;
//         r.row_total = r.unit_total * r.qty;
//     }

//     function render() {
//         let tbody = $('#products_table tbody');
//         tbody.empty();

//         if (!rows.length) {
//             tbody.html('<tr><td colspan="7" class="text-center">No products added</td></tr>');
//             updateFooter();
//             return;
//         }

//         rows.forEach((r, i) => {
//             recalcRow(r);

//             tbody.append(`
//                 <tr>
//                     <td>
//                         <select 
//     class="form-control form-control-sm product-select js-product-ajax"
//     data-index="${i}"
//     data-ajax--url="${NX.site_url}/feed/products">
// </select>

               
//                     </td>
//                     <!-- Editable UOM field (input) -->
//                     <td>
//                         <input type="text" class="form-control form-control-sm uom-input" data-index="${i}" value="${r.uom}">
//                     </td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm price"
//                                data-index="${i}" value="${r.price}">
//                     </td>
//                     <td>
//                         <select class="form-control form-control-sm gst" data-index="${i}">
//                             <option value="0">0%</option>
//                             ${window.GST.map(g => `
//                                 <option value="${g.gst}" ${g.gst == r.gst ? 'selected' : ''}>
//                                     ${g.gst}%
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm qty"
//                                data-index="${i}" value="${r.qty}">
//                     </td>
//                     <td>${r.row_total.toFixed(2)}</td>
//                     <td>
//                         <button class="btn btn-sm btn-danger del" data-index="${i}">✖</button>
//                     </td>
//                 </tr>
//             `);
//             let $lastRow = tbody.find('tr:last');
// let $select = $lastRow.find('.js-product-ajax');

// initProductSelect($select, i);


//         });

//         updateFooter();
//     }

//     window.SO_COMPANY_STATE = null;
//     window.SO_CLIENT_STATE = null;
//     window.SO_STATES_READY = false;

//     function updateFooter() {
//         let totalGstAmount = 0;
//         let grandTotal = 0;

//         rows.forEach(r => {
//             recalcRow(r);
//             totalGstAmount += r.unit_gst * r.qty;
//             grandTotal += r.row_total;
//         });

//         let cState = (window.SO_COMPANY_STATE || '').toLowerCase();
//         let uState = (window.SO_CLIENT_STATE || '').toLowerCase();
//         let sameState = cState && uState && cState === uState;

//         $('#cgst_row, #sgst_row, #igst_row').hide();
//         $('#cgst_amount, #sgst_amount, #igst_amount').val('');
//         $('#cgst_percent, #sgst_percent, #igst_percent').text('');

//         if (totalGstAmount > 0) {
//             if (sameState) {
//                 let half = totalGstAmount / 2;
//                 $('#cgst_row, #sgst_row').show();
//                 $('#igst_row').hide();
//                 $('#cgst_amount').val(half.toFixed(2));
//                 $('#sgst_amount').val(half.toFixed(2));
//                 $('#cgst_percent').text('(½ GST)');
//                 $('#sgst_percent').text('(½ GST)');
//             } else {
//                 $('#igst_row').show();
//                 $('#cgst_row, #sgst_row').hide();
//                 $('#igst_amount').val(totalGstAmount.toFixed(2));
//                 $('#igst_percent').text('(Full GST)');
//             }
//         }

//         $('#grand_total').val(grandTotal.toFixed(2));
//         $('#quotationAmountQuox').val(grandTotal.toFixed(2));
//         $('#products_json').val(JSON.stringify(rows));
//     }

//     $('#addProductRow').off().on('click', function () {
//         rows.push(newRow());
//         render();
//     });
//    function initProductSelect($select, rowIndex) {

//     if ($select.hasClass("select2-hidden-accessible")) {
//         return;
//     }

//     let row = rows[rowIndex];

//     $select.select2({
//         width: '100%',
//         ajax: {
//             url: $select.data('ajax--url'),
          
//             dataType: 'json',
//             delay: 250,
//             data: function (params) {
//                 return { term: params.term };
//             },
//             // processResults: function (data) {
//             //     return {
//             //         results: data.map(function (item) {
//             //             return {
//             //                 id: item.product_id,
//             //                 text: item.product_name,
//             //                 product_name: item.product_name,
//             //                 std_uom: item.std_uom,
//             //                 sell_p: item.sell_p
//             //             };
//             //         })
//             //     };
//             // }
//             processResults: function (data, params) {

//                     let results = data.map(function (item) {
//                         return {
//                             id: item.product_id,
//                             text: item.product_name,
//                             product_name: item.product_name,
//                             std_uom: item.std_uom,
//                             sell_p: item.sell_p
//                         };
//                     });

//                     // If NO RESULT → add "Add new product"
//                     if (results.length === 0 && params.term && params.term.trim() !== "") {
//                         results.push({
//                             id: "new_product",
//                             text: "➕ Add new: " + params.term,
//                             new_name: params.term   // store user search text
//                         });
//                     }

//                     return { results: results };
//                 }

//         }
//     });

//     // If row already has a product, manually create a new <option> for Select2
//     if (row.product_id) {
//         let option = new Option(row.product_name, row.product_id, true, true);
//         $(option).attr('data-name', row.product_name);
//         $(option).attr('data-uom', row.uom);
//         $(option).attr('data-price', row.price);

//         $select.append(option).trigger('change');
//     }
// }


//     // PRODUCT SELECT
//     // $(document).off('change', '.product-select').on('change', '.product-select', function () {
//     //     let i = $(this).data('index');
//     //     let o = $('option:selected', this);

//     //     rows[i].product_id = o.val();
//     //     rows[i].product_name = o.data('name');
//     //     rows[i].uom = o.data('uom');
//     //     rows[i].price = parseFloat(o.data('price')) || 0;

//     //     // only update row UI
//     //     recalcRow(rows[i]);
//     //     let $tr = $(this).closest('tr');
//     //     $tr.find('td').eq(1).find('input').val(rows[i].uom);  // Update UOM input field
//     //     $tr.find('.price').val(rows[i].price);
//     //     $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//     //     updateFooter();
//     // });
// // $(document).off('select2:select', '.product-select')
// // .on('select2:select', '.product-select', function (e) {

// //     let i = $(this).data('index');
// //     let data = e.params.data;

// //     rows[i].product_id = data.id;
// //     rows[i].product_name = data.product_name;
// //     rows[i].uom = data.std_uom;
// //     rows[i].price = parseFloat(data.sell_p) || 0;

// //     recalcRow(rows[i]);

// //     let $tr = $(this).closest('tr');
// //     $tr.find('.uom-input').val(rows[i].uom);
// //     $tr.find('.price').val(rows[i].price);
// //     $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

// //     updateFooter();
// // });
// $(document).off('select2:select', '.product-select')
// .on('select2:select', '.product-select', function (e) {

//     let i = $(this).data('index');
//     let data = e.params.data;
//     let $select = $(this);

//     // -------------------------
//     // CASE 1: Add new product
//     // -------------------------
//     if (data.id === "new_product") {

//         let name = data.new_name;

//         $.post({
//             url: $select.data('ajax--url'),
//             data: {
//                 product_name: name,
//                 _token: $('meta[name="csrf-token"]').attr('content')
//             },
//             success: function (p) {

//                 // Insert newly created product into Select2
//                 let option = new Option(p.product_name, p.product_id, true, true);
//                 $select.append(option).trigger('change');

//                 // update rows array
//                 rows[i].product_id = p.product_id;
//                 rows[i].product_name = p.product_name;
//                 rows[i].uom = p.std_uom;
//                 rows[i].price = parseFloat(p.sell_p) || 0;

//                 recalcRow(rows[i]);

//                 let $tr = $select.closest('tr');
//                 $tr.find('.uom-input').val(rows[i].uom);
//                 $tr.find('.price').val(rows[i].price);
//                 $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//                 updateFooter();
//             }
//         });

//         return; // stop normal flow
//     }

//     // -------------------------
//     // CASE 2: normal existing product
//     // -------------------------
//     rows[i].product_id = data.id;
//     rows[i].product_name = data.product_name;
//     rows[i].uom = data.std_uom;
//     rows[i].price = parseFloat(data.sell_p) || 0;

//     recalcRow(rows[i]);

//     let $tr = $(this).closest('tr');
//     $tr.find('.uom-input').val(rows[i].uom);
//     $tr.find('.price').val(rows[i].price);
//     $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//     updateFooter();
// });

//     // Editable UOM input (new functionality)
//     $(document).off('input', '.uom-input').on('input', '.uom-input', function () {
//         let i = $(this).data('index');
//         let newUom = $(this).val();  // Get the edited UOM
//         rows[i].uom = newUom;  // Update the corresponding row

//         // Update row UI and recalculate totals
//         recalcRow(rows[i]);
//         let $tr = $(this).closest('tr');
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//         updateFooter();
//     });

//     // PRICE / QTY CHANGE (cursor + scroll preserved)
//     $(document).off('input', '.qty, .price').on('input', '.qty, .price', function () {
//         let $input = $(this);
//         let i = $input.data('index');
//         let $tr = $input.closest('tr');
//         let cursorPos = $input[0].selectionStart;

//         rows[i].qty = parseFloat($tr.find('.qty').val()) || 1;
//         rows[i].price = parseFloat($tr.find('.price').val()) || 0;
//         recalcRow(rows[i]);

//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
//         updateFooter();

//         $input[0].setSelectionRange(cursorPos, cursorPos);
//     });

//     // GST CHANGE
//     $(document).off('change', '.gst').on('change', '.gst', function () {
//         let i = $(this).data('index');
//         let $tr = $(this).closest('tr');
//         rows[i].gst = parseFloat($(this).val()) || 0;
//         recalcRow(rows[i]);
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
//         updateFooter();
//     });

//     // DELETE
//     $(document).off('click', '.del').on('click', '.del', function () {
//         rows.splice($(this).data('index'), 1);
//         render();
//     });

//     // function loadAddressDetails() {
//     //     let companyId = $('#company_id').val() || 0;
//     //     let clientId = $('#bill_clientid').val() || 0;

//     //     $.get("/quo/address-details", { company_id: companyId, client_id: clientId }, function (res) {
//     //         if (res.company) {
//     //             $('#company_address_box').html(`<b>Address:</b> ${res.company.address_1}, <b>City:</b> ${res.company.city}, <b>State:</b> ${res.company.state}`).show();
//     //             window.SO_COMPANY_STATE = res.company.state?.trim() || '';
//     //         }
//     //         if (res.client) {
//     //             $('#customer_address_box').html(`<b>Address:</b> ${res.client.address}, <b>City:</b> ${res.client.city}, <b>State:</b> ${res.client.state}`).show();
//     //             window.SO_CLIENT_STATE = res.client.state?.trim() || '';
//     //         }
//     //         updateFooter();
//     //     });
//     // }
// function loadAddressDetails() {
//     let companyId = $('#company_id').val() || 0;
//     let clientId = $('#bill_clientid').val() || 0;

//     $.get("/quo/address-details", { company_id: companyId, client_id: clientId }, function (res) {
//         if (res.company) {
//             // Assuming you now get address_1, address_2, city, state, zipcode, country
//             $('#company_address_box').html(`
//                 <b>Address:</b> ${res.company.address_2}, ${res.company.address_2 ? res.company.address_2 + ', ' : ''} 
//                 <b>City:</b> ${res.company.city}, <b>State:</b> ${res.company.state}, 
//                 <b>Zipcode:</b> ${res.company.zipcode}, <b>Country:</b> ${res.company.country}
//             `).show();
//             window.SO_COMPANY_STATE = res.company.state?.trim() || '';
//         }
//         if (res.client) {
//             // Assuming you now get address, city, state, zipcode, and country
//             $('#customer_address_box').html(`
//                 <b>Address:</b> ${res.client.address}, 
//                 <b>City:</b> ${res.client.city}, 
//                 <b>State:</b> ${res.client.state}, 
//                 <b>Zipcode:</b> ${res.client.zipcode}, 
//                 <b>Country:</b> ${res.client.country}
//             `).show();
//             window.SO_CLIENT_STATE = res.client.state?.trim() || '';
//         }
//         updateFooter();
//     });
// }

//     $(document).on('change', '#company_id', loadAddressDetails);
//     $(document).on('change', '#bill_clientid', loadAddressDetails);

//     render();
// };

window.NXQuotationProductManage = function () {

    let rows = [];

    // Initialize rows from window.items if available
    if (window.items && Array.isArray(window.items)) {
        rows = window.items.map(item => ({
            product_id: item.product_id,
            product_name: item.product_name,
            uom: item.uom,
              hsn: item.hsn || '12', 
            price: item.price,
            qty: item.qty,
            gst: item.gst,
            unit_gst: 0,      // this will be calculated
            unit_total: 0,    // this will be calculated
            row_total: 0      // this will be calculated
        }));
    }

    function newRow() {
        return {
            product_id: '',
            product_name: '',
            uom: '',
              hsn: '', 
            price: 0,
            qty: 1,
            gst: 0,          // GST %
            unit_gst: 0,     // per unit GST
            unit_total: 0,   // per unit total incl GST
            row_total: 0     // qty * unit_total
        };
    }

    function recalcRow(r) {
        r.unit_gst = (r.price * r.gst) / 100;
        r.unit_total = r.price + r.unit_gst;
        r.row_total = r.unit_total * r.qty;
    }

    function render() {
        let tbody = $('#products_table tbody');
        tbody.empty();

        if (!rows.length) {
            tbody.html('<tr><td colspan="7" class="text-center">No products added</td></tr>');
            updateFooter();
            return;
        }

        rows.forEach((r, i) => {
            recalcRow(r);

            tbody.append(`
                <tr>
                    <td>
                        <select 
                            class="form-control form-control-sm product-select js-product-ajax"
                            data-index="${i}"
                            data-ajax--url="${NX.site_url}/feed/products">
                        </select>
                    </td>
                    
                    <!-- Editable UOM field (input) -->
                    <td>
                        <input type="text" class="form-control form-control-sm uom-input" data-index="${i}" value="${r.uom}">
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm hsn-input" data-index="${i}" value="${r.hsn}">
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm price"
                               data-index="${i}" value="${r.price}">
                    </td>
                    <td>
                        <select class="form-control form-control-sm gst" data-index="${i}">
                            <option value="0">0%</option>
                            ${window.GST.map(g => `
                                <option value="${g.gst}" ${g.gst == r.gst ? 'selected' : ''}>
                                    ${g.gst}%
                                </option>
                            `).join('')}
                        </select>
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm qty"
                               data-index="${i}" value="${r.qty}">
                    </td>
                    <td>${r.row_total.toFixed(2)}</td>
                    <td>
                        <button class="btn btn-sm btn-danger del" data-index="${i}">✖</button>
                    </td>
                </tr>
            `);
            let $lastRow = tbody.find('tr:last');
            let $select = $lastRow.find('.js-product-ajax');

            initProductSelect($select, i);
        });

        updateFooter();
    }

    window.SO_COMPANY_STATE = null;
    window.SO_CLIENT_STATE = null;
    window.SO_STATES_READY = false;

    function updateFooter() {
        let totalGstAmount = 0;
        let grandTotal = 0;

        rows.forEach(r => {
            recalcRow(r);
            totalGstAmount += r.unit_gst * r.qty;
            grandTotal += r.row_total;
        });

        let cState = (window.SO_COMPANY_STATE || '').toLowerCase();
        let uState = (window.SO_CLIENT_STATE || '').toLowerCase();
        let sameState = cState && uState && cState === uState;

        $('#cgst_row, #sgst_row, #igst_row').hide();
        $('#cgst_amount, #sgst_amount, #igst_amount').val('');
        $('#cgst_percent, #sgst_percent, #igst_percent').text('');

        if (totalGstAmount > 0) {
            if (sameState) {
                let half = totalGstAmount / 2;
                $('#cgst_row, #sgst_row').show();
                $('#igst_row').hide();
                $('#cgst_amount').val(half.toFixed(2));
                $('#sgst_amount').val(half.toFixed(2));
                $('#cgst_percent').text('(½ GST)');
                $('#sgst_percent').text('(½ GST)');
            } else {
                $('#igst_row').show();
                $('#cgst_row, #sgst_row').hide();
                $('#igst_amount').val(totalGstAmount.toFixed(2));
                $('#igst_percent').text('(Full GST)');
            }
        }

        $('#grand_total').val(grandTotal.toFixed(2));
        $('#quotationAmountQuox').val(grandTotal.toFixed(2));
        $('#products_json').val(JSON.stringify(rows));
    }

    $('#addProductRow').off().on('click', function () {
        rows.push(newRow());
        render();
    });

    function initProductSelect($select, rowIndex) {
        if ($select.hasClass("select2-hidden-accessible")) {
            return;
        }

        let row = rows[rowIndex];

        $select.select2({
            width: '100%',
            ajax: {
                url: $select.data('ajax--url'),
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { term: params.term };
                },
                processResults: function (data, params) {
                    let results = data.map(function (item) {
                        return {
                            id: item.product_id,
                            text: item.product_name,
                            product_name: item.product_name,
                            std_uom: item.std_uom,
                            sell_p: item.sell_p,
                            hsn: item.hsn 
                        };
                    });

                    // If NO RESULT → add "Add new product"
                    if (results.length === 0 && params.term && params.term.trim() !== "") {
                        results.push({
                            id: "new_product",
                            text: "➕ Add new: " + params.term,
                            new_name: params.term   // store user search text
                        });
                    }

                    return { results: results };
                }
            }
        });

        // If row already has a product, manually create a new <option> for Select2
        if (row.product_id) {
            let option = new Option(row.product_name, row.product_id, true, true);
            $(option).attr('data-name', row.product_name);
            $(option).attr('data-uom', row.uom);
            $(option).attr('data-price', row.price);

            $select.append(option).trigger('change');
        }
    }

    // -------------------------
    // CASE 1: Handle product select and update row details
    // -------------------------
    $(document).off('select2:select', '.product-select')
    .on('select2:select', '.product-select', function (e) {
        let i = $(this).data('index');
        let data = e.params.data;
        let $select = $(this);

        // -------------------------
        // CASE 1: Add new product
        // -------------------------
        if (data.id === "new_product") {

            let name = data.new_name;

            $.post({
                url: $select.data('ajax--url'),
                data: {
                    product_name: name,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (p) {
                    // Insert newly created product into Select2
                    let option = new Option(p.product_name, p.product_id, true, true);
                    $select.append(option).trigger('change');

                    // Update rows array
                    rows[i].product_id = p.product_id;
                    rows[i].product_name = p.product_name;
                    rows[i].uom = p.std_uom;
                    rows[i].hsn = data.hsn ; 
                    rows[i].price = parseFloat(p.sell_p) || 0;

                    recalcRow(rows[i]);

                    let $tr = $select.closest('tr');
                    $tr.find('.uom-input').val(rows[i].uom);
                    $tr.find('.price').val(rows[i].price);
                    $tr.find('.hsn-input').val(rows[i].hsn);
                    $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

                    updateFooter();
                }
            });

            return; // stop normal flow
        }

        // -------------------------
        // CASE 2: normal existing product
        // -------------------------
        rows[i].product_id = data.id;
        rows[i].product_name = data.product_name;
        rows[i].uom = data.std_uom;
        rows[i].hsn = data.hsn ; 

        rows[i].price = parseFloat(data.sell_p) || 0;

        recalcRow(rows[i]);

        let $tr = $(this).closest('tr');
        $tr.find('.uom-input').val(rows[i].uom);
        $tr.find('.price').val(rows[i].price);
                    $tr.find('.hsn-input').val(rows[i].hsn);

        $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

        updateFooter();
    });

    // -------------------------
    // PRICE / QTY CHANGE
    // -------------------------
    $(document).off('input', '.qty, .price').on('input', '.qty, .price', function () {
        let $input = $(this);
        let i = $input.data('index');
        let $tr = $input.closest('tr');
        let cursorPos = $input[0].selectionStart;

        rows[i].qty = parseFloat($tr.find('.qty').val()) || 1;
        rows[i].price = parseFloat($tr.find('.price').val()) || 0;
        recalcRow(rows[i]);

        $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
        updateFooter();

        $input[0].setSelectionRange(cursorPos, cursorPos);
    });

    // -------------------------
    // GST CHANGE
    // -------------------------
    $(document).off('change', '.gst').on('change', '.gst', function () {
        let i = $(this).data('index');
        let $tr = $(this).closest('tr');
        rows[i].gst = parseFloat($(this).val()) || 0;
        recalcRow(rows[i]);
        $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
        updateFooter();
    });
$(document).on('input', '.hsn-input', function () {
    let i = $(this).data('index');
    rows[i].hsn = $(this).val();
    updateFooter();
});
    // -------------------------
    // DELETE PRODUCT
    // -------------------------
    $(document).off('click', '.del').on('click', '.del', function () {
        rows.splice($(this).data('index'), 1);
        render();
    });
function loadAddressDetails() {
    let companyId = $('#company_id').val() || 0;
    let clientId = $('#bill_clientid').val() || 0;

    $.get("/quo/address-details", { company_id: companyId, client_id: clientId }, function (res) {
        if (res.company) {
            // Assuming you now get address_1, address_2, city, state, zipcode, country
            $('#company_address_box').html(`
                <b>Address:</b> ${res.company.address_2}, ${res.company.address_2 ? res.company.address_2 + ', ' : ''} 
                <b>City:</b> ${res.company.city}, <b>State:</b> ${res.company.state}, 
                <b>Zipcode:</b> ${res.company.zipcode}, <b>Country:</b> ${res.company.country}
            `).show();
            window.SO_COMPANY_STATE = res.company.state?.trim() || '';
        }
        if (res.client) {
            // Assuming you now get address, city, state, zipcode, and country
            $('#customer_address_box').html(`
                <b>Address:</b> ${res.client.address}, 
                <b>City:</b> ${res.client.city}, 
                <b>State:</b> ${res.client.state}, 
                <b>Zipcode:</b> ${res.client.zipcode}, 
                <b>Country:</b> ${res.client.country}
            `).show();
            window.SO_CLIENT_STATE = res.client.state?.trim() || '';
        }
        updateFooter();
    });
}

    $(document).on('change', '#company_id', loadAddressDetails);
    $(document).on('change', '#bill_clientid', loadAddressDetails);
    setTimeout(function() {
    if (!$('#company_id').val()) {
    $('#company_id').val(1).trigger('change');
}
  }, 1000);
    render(); // Initially render rows from the server data
};

// window.NXQuotationProductModalGSTInit = function () {
//     let rows = [];

//     $('#cgst_row, #sgst_row, #igst_row').hide();
//     let quoAmount = $('#modal_base_amount').val();
//     $('#quotationAmountQuox').val(quoAmount);

//     function newRow() {
//         return {
//             product_id: '',
//             product_name: '',
//             uom: '',
//             price: 0,
//             qty: 1,
//             gst: 0,
//             unit_gst: 0,
//             unit_total: 0,
//             row_total: 0
//         };
//     }

//     function recalcRow(r) {
//         r.unit_gst = (r.price * r.gst) / 100;
//         r.unit_total = r.price + r.unit_gst;
//         r.row_total = r.unit_total * r.qty;
//     }

//     function render() {
//         let tbody = $('#products_table tbody');
//         tbody.empty();

//         if (!rows.length) {
//             tbody.html('<tr><td colspan="7" class="text-center">No products added</td></tr>');
//             updateFooter();
//             return;
//         }

//         rows.forEach((r, i) => {
//             recalcRow(r);

//             tbody.append(`
//                 <tr>
//                     <td>
//                         <select class="form-control form-control-sm product-select" data-index="${i}">
//                             <option value="">Select</option>
//                             ${window.PRODUCTS.map(p => `
//                                 <option value="${p.product_id}"
//                                     data-name="${p.product_name}"
//                                     data-uom="${p.std_uom}"
//                                     data-price="${p.sell_p}"
//                                     ${p.product_id == r.product_id ? 'selected' : ''}>
//                                     ${p.product_name}
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>${r.uom}</td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm price"
//                                data-index="${i}" value="${r.price}">
//                     </td>
//                     <td>
//                         <select class="form-control form-control-sm gst" data-index="${i}">
//                             <option value="0">0%</option>
//                             ${window.GST.map(g => `
//                                 <option value="${g.gst}" ${g.gst == r.gst ? 'selected' : ''}>
//                                     ${g.gst}%
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm qty"
//                                data-index="${i}" value="${r.qty}">
//                     </td>
//                     <td>${r.row_total.toFixed(2)}</td>
//                     <td>
//                         <button class="btn btn-sm btn-danger del" data-index="${i}">✖</button>
//                     </td>
//                 </tr>
//             `);
//         });

//         updateFooter();
//     }

//     function updateFooter() {

//         let totalGst = 0;
//         let grandTotal = 0;

//         rows.forEach(r => {
//             totalGst += r.gst * r.qty;
//             grandTotal += r.row_total;
//         });

//         let companyState = ($('#modal_company_state').val() || '').trim().toLowerCase();
//         let clientState = ($('#modal_client_state').val() || '').trim().toLowerCase();

//         let sameState = companyState && clientState && companyState === clientState;

//         // RESET
//         $('#cgst_row, #sgst_row, #igst_row').hide();
//         $('#cgst_amount, #sgst_amount, #igst_amount').val('');
//         $('#cgst_percent, #sgst_percent, #igst_percent').text('');

//         if (totalGst > 0) {

//             if (sameState) {
//                 // ✅ CGST + SGST
//                 let half = totalGst / 2;

//                 $('#cgst_row, #sgst_row').show();
//                 $('#igst_row').hide();

//                 $('#cgst_amount').val(half.toFixed(2));
//                 $('#sgst_amount').val(half.toFixed(2));

//                 $('#cgst_percent').text('(½ GST)');
//                 $('#sgst_percent').text('(½ GST)');

//             } else {
//                 // ✅ IGST
//                 $('#igst_row').show();
//                 $('#cgst_row, #sgst_row').hide();

//                 $('#igst_amount').val(totalGst.toFixed(2));
//                 $('#igst_percent').text('(Full GST)');
//             }
//         }

//         let newAmount = parseFloat(quoAmount) + parseFloat(grandTotal.toFixed(2));

//         $('#grand_total').val(grandTotal.toFixed(2));
//         $('#quotationAmountQuox').val(newAmount);

//         $('#products_json').val(JSON.stringify(rows));
//     }

//     $('#addProductRow').off().on('click', function () {
//         rows.push(newRow());
//         render();
//     });

//     // PRODUCT SELECT
//     $(document).off('change', '.product-select').on('change', '.product-select', function () {
//         let i = $(this).data('index');
//         let o = $('option:selected', this);

//         rows[i].product_id = o.val();
//         rows[i].product_name = o.data('name');
//         rows[i].uom = o.data('uom');
//         rows[i].price = parseFloat(o.data('price')) || 0;

//         render();
//     });

//     // PRICE / QTY CHANGE
//     $(document).off('input', '.qty, .price').on('input', '.qty, .price', function () {
//         let i = $(this).data('index');
//         rows[i].qty = parseFloat($(this).closest('tr').find('.qty').val()) || 1;
//         rows[i].price = parseFloat($(this).closest('tr').find('.price').val()) || 0;
//         render();
//     });

//     // GST CHANGE
//     $(document).off('change', '.gst').on('change', '.gst', function () {
//         let i = $(this).data('index');
//         rows[i].gst = parseFloat($(this).val()) || 0;
//         render();
//     });

//     // DELETE
//     $(document).off('click', '.del').on('click', '.del', function () {
//         rows.splice($(this).data('index'), 1);
//         render();
//     });
// };
window.NXQuotationProductModalGSTInit = function () {
    let rows = [];

    // Prepopulate rows with existing quotation items
    window.QUOTATION_ITEMS.forEach(item => {
        rows.push({
            product_id: item.product_id,
            product_name: item.product_name,
            uom: item.uom,
            price: parseFloat(item.unit_price) || 0,  // Use unit_price from the database
            qty: item.quantity,
            gst: parseFloat(item.gst_percent) || 0,  // Use gst_percent from the database
            unit_gst: 0,
            unit_total: 0,
            row_total: 0
        });
    });

    // Initialize other fields in the modal
    $('#cgst_row, #sgst_row, #igst_row').hide();
    let quoAmount = $('#modal_base_amount').val();
    $('#quotationAmountQuox').val(quoAmount);

    function newRow() {
        return {
            product_id: '',
            product_name: '',
            uom: '',           // UOM will be editable
            price: 0,
            qty: 1,
            gst: 0,            // GST percentage
            unit_gst: 0,       // GST per unit
            unit_total: 0,     // Price + GST per unit
            row_total: 0       // Price * Quantity * Unit Total
        };
    }

    function recalcRow(r) {
        r.unit_gst = (r.price * r.gst) / 100;  // Recalculate GST per unit
        r.unit_total = r.price + r.unit_gst;   // Total per unit including GST
        r.row_total = r.unit_total * r.qty;    // Row total including GST and Quantity
    }

    function render() {
        let tbody = $('#products_table tbody');
        tbody.empty();

        if (!rows.length) {
            tbody.html('<tr><td colspan="7" class="text-center">No products added</td></tr>');
            updateFooter();
            return;
        }

        rows.forEach((r, i) => {
            recalcRow(r);

            tbody.append(`
                <tr>
                    <td>
                        <select class="form-control form-control-sm product-select" data-index="${i}">
                            <option value="">Select</option>
                            ${window.PRODUCTS.map(p => `
                                <option value="${p.product_id}"
                                    data-name="${p.product_name}"
                                    data-uom="${p.std_uom}"
                                    data-price="${p.sell_p}"
                                    ${p.product_id == r.product_id ? 'selected' : ''}>
                                    ${p.product_name}
                                </option>
                            `).join('')}
                        </select>
                    </td>
                    <td>
                        <input type="text" class="form-control form-control-sm uom-input" data-index="${i}" value="${r.uom}">
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm price" data-index="${i}" value="${r.price}">
                    </td>
                    <td>
                        <select class="form-control form-control-sm gst" data-index="${i}">
                            <option value="0">0%</option>
                            ${window.GST.map(g => `
                                <option value="${g.gst}" ${g.gst == r.gst ? 'selected' : ''}>
                                    ${g.gst}%
                                </option>
                            `).join('')}
                        </select>
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm qty" data-index="${i}" value="${r.qty}">
                    </td>
                    <td>${r.row_total.toFixed(2)}</td>
                    <td>
                        <button class="btn btn-sm btn-danger del" data-index="${i}">✖</button>
                    </td>
                </tr>
            `);
        });

        updateFooter();
    }

    function updateFooter() {
        let totalGstAmount = 0;
        let grandTotal = 0;

        rows.forEach(r => {
            recalcRow(r);
            totalGstAmount += r.unit_gst * r.qty;
            grandTotal += r.row_total;
        });

        let cState = (window.SO_COMPANY_STATE || '').toLowerCase();
        let uState = (window.SO_CLIENT_STATE || '').toLowerCase();
        let sameState = cState && uState && cState === uState;

        $('#cgst_row, #sgst_row, #igst_row').hide();
        $('#cgst_amount, #sgst_amount, #igst_amount').val('');
        $('#cgst_percent, #sgst_percent, #igst_percent').text('');

        if (totalGstAmount > 0) {
            if (sameState) {
                let half = totalGstAmount / 2;
                $('#cgst_row, #sgst_row').show();
                $('#igst_row').hide();
                $('#cgst_amount').val(half.toFixed(2));
                $('#sgst_amount').val(half.toFixed(2));
                $('#cgst_percent').text('(½ GST)');
                $('#sgst_percent').text('(½ GST)');
            } else {
                $('#igst_row').show();
                $('#cgst_row, #sgst_row').hide();
                $('#igst_amount').val(totalGstAmount.toFixed(2));
                $('#igst_percent').text('(Full GST)');
            }
        }

        $('#grand_total').val(grandTotal.toFixed(2));
        $('#quotationAmountQuox').val(grandTotal.toFixed(2));
        $('#products_json').val(JSON.stringify(rows));
    }

    $('#addProductRow').off().on('click', function () {
        rows.push(newRow());
        render();
    });

    // Product Select
    $(document).off('change', '.product-select').on('change', '.product-select', function () {
        let i = $(this).data('index');
        let o = $('option:selected', this);

        rows[i].product_id = o.val();
        rows[i].product_name = o.data('name');
        rows[i].uom = o.data('uom');
        rows[i].price = parseFloat(o.data('price')) || 0;

        // Update row UI and recalculate totals
        recalcRow(rows[i]);
        let $tr = $(this).closest('tr');
        $tr.find('td').eq(1).find('input').val(rows[i].uom);  // Update UOM input field
        $tr.find('.price').val(rows[i].price);
        $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

        updateFooter();
    });

    // Editable UOM input
    $(document).off('input', '.uom-input').on('input', '.uom-input', function () {
        let i = $(this).data('index');
        let newUom = $(this).val();  // Get the edited UOM
        rows[i].uom = newUom;  // Update the corresponding row

        // Update row UI and recalculate totals
        recalcRow(rows[i]);
        let $tr = $(this).closest('tr');
        $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

        updateFooter();
    });

    // Price / Quantity Change
    $(document).off('input', '.qty, .price').on('input', '.qty, .price', function () {
        let $input = $(this);
        let i = $input.data('index');
        let $tr = $input.closest('tr');
        let cursorPos = $input[0].selectionStart;

        rows[i].qty = parseFloat($tr.find('.qty').val()) || 1;
        rows[i].price = parseFloat($tr.find('.price').val()) || 0;
        recalcRow(rows[i]);

        $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
        updateFooter();

        $input[0].setSelectionRange(cursorPos, cursorPos);
    });

    // GST Change
    $(document).off('change', '.gst').on('change', '.gst', function () {
        let i = $(this).data('index');
        let $tr = $(this).closest('tr');
        rows[i].gst = parseFloat($(this).val()) || 0;
        recalcRow(rows[i]);
        $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
        updateFooter();
    });

    // Delete Row
    $(document).off('click', '.del').on('click', '.del', function () {
        rows.splice($(this).data('index'), 1);
        render();
    });

    render();
};

//if you want only the product adding the Quo use this 
// window.NXQuotationProductModalGSTInit = function () {
//     let rows = [];

//     $('#cgst_row, #sgst_row, #igst_row').hide();
//     let quoAmount = $('#modal_base_amount').val();
//     $('#quotationAmountQuox').val(quoAmount);

//     function newRow() {
//         return {
//             product_id: '',
//             product_name: '',
//             uom: '',           // UOM will be editable
//             price: 0,
//             qty: 1,
//             gst: 0,            // GST percentage
//             unit_gst: 0,       // GST per unit
//             unit_total: 0,     // Price + GST per unit
//             row_total: 0       // Price * Quantity * Unit Total
//         };
//     }

//     function recalcRow(r) {
//         r.unit_gst = (r.price * r.gst) / 100;  // Recalculate GST per unit
//         r.unit_total = r.price + r.unit_gst;   // Total per unit including GST
//         r.row_total = r.unit_total * r.qty;    // Row total including GST and Quantity
//     }

//     function render() {
//         let tbody = $('#products_table tbody');
//         tbody.empty();

//         if (!rows.length) {
//             tbody.html('<tr><td colspan="7" class="text-center">No products added</td></tr>');
//             updateFooter();
//             return;
//         }

//         rows.forEach((r, i) => {
//             recalcRow(r);

//             tbody.append(`
//                 <tr>
//                     <td>
//                         <select class="form-control form-control-sm product-select" data-index="${i}">
//                             <option value="">Select</option>
//                             ${window.PRODUCTS.map(p => `
//                                 <option value="${p.product_id}"
//                                     data-name="${p.product_name}"
//                                     data-uom="${p.std_uom}"
//                                     data-price="${p.sell_p}"
//                                     ${p.product_id == r.product_id ? 'selected' : ''}>
//                                     ${p.product_name}
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>
//                         <input type="text" class="form-control form-control-sm uom-input" data-index="${i}" value="${r.uom}">
//                     </td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm price" data-index="${i}" value="${r.price}">
//                     </td>
//                     <td>
//                         <select class="form-control form-control-sm gst" data-index="${i}">
//                             <option value="0">0%</option>
//                             ${window.GST.map(g => `
//                                 <option value="${g.gst}" ${g.gst == r.gst ? 'selected' : ''}>
//                                     ${g.gst}%
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm qty" data-index="${i}" value="${r.qty}">
//                     </td>
//                     <td>${r.row_total.toFixed(2)}</td>
//                     <td>
//                         <button class="btn btn-sm btn-danger del" data-index="${i}">✖</button>
//                     </td>
//                 </tr>
//             `);
//         });

//         updateFooter();
//     }

//     function updateFooter() {
//         let totalGstAmount = 0;
//         let grandTotal = 0;

//         rows.forEach(r => {
//             recalcRow(r);
//             totalGstAmount += r.unit_gst * r.qty;
//             grandTotal += r.row_total;
//         });

//         let cState = (window.SO_COMPANY_STATE || '').toLowerCase();
//         let uState = (window.SO_CLIENT_STATE || '').toLowerCase();
//         let sameState = cState && uState && cState === uState;

//         $('#cgst_row, #sgst_row, #igst_row').hide();
//         $('#cgst_amount, #sgst_amount, #igst_amount').val('');
//         $('#cgst_percent, #sgst_percent, #igst_percent').text('');

//         if (totalGstAmount > 0) {
//             if (sameState) {
//                 let half = totalGstAmount / 2;
//                 $('#cgst_row, #sgst_row').show();
//                 $('#igst_row').hide();
//                 $('#cgst_amount').val(half.toFixed(2));
//                 $('#sgst_amount').val(half.toFixed(2));
//                 $('#cgst_percent').text('(½ GST)');
//                 $('#sgst_percent').text('(½ GST)');
//             } else {
//                 $('#igst_row').show();
//                 $('#cgst_row, #sgst_row').hide();
//                 $('#igst_amount').val(totalGstAmount.toFixed(2));
//                 $('#igst_percent').text('(Full GST)');
//             }
//         }

//         $('#grand_total').val(grandTotal.toFixed(2));
//         $('#quotationAmountQuox').val(grandTotal.toFixed(2));
//         $('#products_json').val(JSON.stringify(rows));
//     }

//     $('#addProductRow').off().on('click', function () {
//         rows.push(newRow());
//         render();
//     });

//     // PRODUCT SELECT
//     $(document).off('change', '.product-select').on('change', '.product-select', function () {
//         let i = $(this).data('index');
//         let o = $('option:selected', this);

//         rows[i].product_id = o.val();
//         rows[i].product_name = o.data('name');
//         rows[i].uom = o.data('uom');
//         rows[i].price = parseFloat(o.data('price')) || 0;

//         // Update row UI and recalculate totals
//         recalcRow(rows[i]);
//         let $tr = $(this).closest('tr');
//         $tr.find('td').eq(1).find('input').val(rows[i].uom);  // Update UOM input field
//         $tr.find('.price').val(rows[i].price);
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//         updateFooter();
//     });

//     // Editable UOM input
//     $(document).off('input', '.uom-input').on('input', '.uom-input', function () {
//         let i = $(this).data('index');
//         let newUom = $(this).val();  // Get the edited UOM
//         rows[i].uom = newUom;  // Update the corresponding row

//         // Update row UI and recalculate totals
//         recalcRow(rows[i]);
//         let $tr = $(this).closest('tr');
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//         updateFooter();
//     });

//     // PRICE / QTY CHANGE (cursor + scroll preserved)
//     $(document).off('input', '.qty, .price').on('input', '.qty, .price', function () {
//         let $input = $(this);
//         let i = $input.data('index');
//         let $tr = $input.closest('tr');
//         let cursorPos = $input[0].selectionStart;

//         rows[i].qty = parseFloat($tr.find('.qty').val()) || 1;
//         rows[i].price = parseFloat($tr.find('.price').val()) || 0;
//         recalcRow(rows[i]);

//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
//         updateFooter();

//         $input[0].setSelectionRange(cursorPos, cursorPos);
//     });

//     // GST CHANGE
//     $(document).off('change', '.gst').on('change', '.gst', function () {
//         let i = $(this).data('index');
//         let $tr = $(this).closest('tr');
//         rows[i].gst = parseFloat($(this).val()) || 0;
//         recalcRow(rows[i]);
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));
//         updateFooter();
//     });

//     // DELETE
//     $(document).off('click', '.del').on('click', '.del', function () {
//         rows.splice($(this).data('index'), 1);
//         render();
//     });

//     render();
// };



// window.NXSaleorderProductManage = function () {

//     let rows = [];

//     // Create a new empty row with default values
//     function newRow() {
//         return {
//             product_id: '',
//             product_name: '',
//             uom: '',
//             price: 0,
//             qty: 1,
//             gst: 0,          // GST %
//             unit_gst: 0,     // per unit GST
//             unit_total: 0,   // per unit total incl GST
//             row_total: 0     // qty * unit_total
//         };
//     }

//     // Recalculate row values based on the price, GST, and quantity
//     function recalcRow(r) {
//         r.unit_gst = (r.price * r.gst) / 100;
//         r.unit_total = r.price + r.unit_gst;
//         r.row_total = r.unit_total * r.qty;
//     }

//     // Render the product table and update totals
//     function render() {
//         let tbody = $('#products_table tbody');
//         tbody.empty();

//         if (!rows.length) {
//             tbody.html('<tr><td colspan="7" class="text-center">No products added</td></tr>');
//             updateFooter();
//             return;
//         }

//         rows.forEach((r, i) => {
//             recalcRow(r);

//             tbody.append(`
//                 <tr>
//                     <td>
//                         <select class="form-control form-control-sm product-select" data-index="${i}">
//                             <option value="">Select</option>
//                             ${window.PRODUCTS.map(p => `
//                                 <option value="${p.product_id}"
//                                     data-name="${p.product_name}"
//                                     data-uom="${p.std_uom}"
//                                     data-price="${p.sell_p}"
//                                     ${p.product_id == r.product_id ? 'selected' : ''}>
//                                     ${p.product_name}
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>${r.uom}</td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm price"
//                                data-index="${i}" value="${r.price}">
//                     </td>
//                     <td>
//                         <select class="form-control form-control-sm gst" data-index="${i}">
//                             <option value="0">0%</option>
//                             ${window.GST.map(g => `
//                                 <option value="${g.gst}" ${g.gst == r.gst ? 'selected' : ''}>
//                                     ${g.gst}%
//                                 </option>
//                             `).join('')}
//                         </select>
//                     </td>
//                     <td>
//                         <input type="number" class="form-control form-control-sm qty"
//                                data-index="${i}" value="${r.qty}">
//                     </td>
//                     <td>${r.row_total.toFixed(2)}</td>
//                     <td>
//                         <button class="btn btn-sm btn-danger del" data-index="${i}">✖</button>
//                     </td>
//                 </tr>
//             `);
//         });

//         updateFooter();
//     }

//     // Update the totals, including GST (CGST/SGST/IGST) and Grand Total
//     function updateFooter() {
//         let totalGstAmount = 0;
//         let grandTotal = 0;

//         rows.forEach(r => {
//             recalcRow(r);
//             totalGstAmount += r.unit_gst * r.qty; // Correct total GST
//             grandTotal += r.row_total;
//         });

//         let cState = (window.SO_COMPANY_STATE || '').toLowerCase();
//         let uState = (window.SO_CLIENT_STATE || '').toLowerCase();
//         let sameState = cState && uState && cState === uState;

//         // RESET UI FIRST
//         $('#cgst_row, #sgst_row, #igst_row').hide();
//         $('#cgst_amount, #sgst_amount, #igst_amount').val('');
//         $('#cgst_percent, #sgst_percent, #igst_percent').text('');

//         if (totalGstAmount > 0) {
//             if (sameState) {
//                 let half = totalGstAmount / 2;
//                 $('#cgst_row, #sgst_row').show();
//                 $('#igst_row').hide();
//                 $('#cgst_amount').val(half.toFixed(2));
//                 $('#sgst_amount').val(half.toFixed(2));
//                 $('#cgst_percent').text('(½ GST)');
//                 $('#sgst_percent').text('(½ GST)');
//             } else {
//                 $('#igst_row').show();
//                 $('#cgst_row, #sgst_row').hide();
//                 $('#igst_amount').val(totalGstAmount.toFixed(2));
//                 $('#igst_percent').text('(Full GST)');
//             }
//         }

//         $('#grand_total').val(grandTotal.toFixed(2));
//         $('#saleOrderAmountQuox').val(grandTotal.toFixed(2));
//         $('#products_json').val(JSON.stringify(rows));
//     }

//     // Add a new product row
//     $('#addProductRow').off().on('click', function () {
//         rows.push(newRow());
//         render();
//     });

//     // Handle product select change (update price, name, and UOM)
//     $(document).off('change', '.product-select').on('change', '.product-select', function () {
//         let i = $(this).data('index');
//         let o = $('option:selected', this);

//         rows[i].product_id = o.val();
//         rows[i].product_name = o.data('name');
//         rows[i].uom = o.data('uom');
//         rows[i].price = parseFloat(o.data('price')) || 0;

//         recalcRow(rows[i]);

//         // Update row UI only
//         let $tr = $(this).closest('tr');
//         $tr.find('.price').val(rows[i].price);
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//         updateFooter();
//     });

//     // Handle price and quantity change (update row total and recalculate totals)
//     $(document).off('input', '.qty, .price').on('input', '.qty, .price', function () {
//         let $input = $(this);
//         let i = $input.data('index');
//         let $tr = $input.closest('tr');

//         // Save cursor position to restore it later
//         let cursorPos = $input[0].selectionStart;

//         rows[i].qty = parseFloat($tr.find('.qty').val()) || 1;
//         rows[i].price = parseFloat($tr.find('.price').val()) || 0;

//         recalcRow(rows[i]);

//         // Update row total only
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//         updateFooter();

//         // Restore cursor position
//         $input[0].setSelectionRange(cursorPos, cursorPos);
//     });

//     // Handle GST change (update row total with new GST)
//     $(document).off('change', '.gst').on('change', '.gst', function () {
//         let i = $(this).data('index');
//         let $tr = $(this).closest('tr');

//         rows[i].gst = parseFloat($(this).val()) || 0;
//         recalcRow(rows[i]);

//         // Update row total (including GST)
//         $tr.find('td').eq(5).text(rows[i].row_total.toFixed(2));

//         updateFooter();
//     });

//     // Handle product row deletion
//     $(document).off('click', '.del').on('click', '.del', function () {
//         rows.splice($(this).data('index'), 1);
//         render();
//     });

//     // Load company and client address details based on selection
//     function loadAddressDetails() {
//         let companyId = $('#company_id_quox').val() || 0;
//         let clientId = $('#bill_clientid_quox').val() || 0;

//             $.get("/sale-order/address-details", { company_id: companyId, client_id: clientId })
//         .done(function (res) {
//             // Reset state values before processing the response
//             window.SO_COMPANY_STATE = null;
//             window.SO_CLIENT_STATE = null;

//             // Process the company address if it exists
//             if (res.company) {
//                 $('#company_address_box').html(`
//                     <b>Address:</b> ${res.company.address_1 || 'N/A'}, 
//                     <b>City:</b> ${res.company.city || 'N/A'}, 
//                     <b>State:</b> ${res.company.state || 'N/A'}
//                 `).show();
//                 window.SO_COMPANY_STATE = res.company.state?.trim() || '';  // Store company state for further use
//             } else {
//                 $('#company_address_box').hide();  // Hide if company data is not available
//             }

//             // Process the client address if it exists
//             if (res.client) {
//                 $('#customer_address_box').html(`
//                     <b>Address:</b> ${res.client.address || 'N/A'}, 
//                     <b>City:</b> ${res.client.city || 'N/A'}, 
//                     <b>State:</b> ${res.client.state || 'N/A'}
//                 `).show();
//                 window.SO_CLIENT_STATE = res.client.state?.trim() || '';  // Store client state for further use
//             } else {
//                 $('#customer_address_box').hide();  // Hide if client data is not available
//             }

//             // Call updateFooter to adjust totals and other footer-related data
//             updateFooter();
//         })
//         .fail(function (jqXHR, textStatus, errorThrown) {
//             console.error('Error fetching address details:', textStatus, errorThrown);
//             $('#company_address_box, #customer_address_box').hide(); // Hide address boxes in case of error
//             // Optionally, show a notification to the user if address could not be loaded
//             $('#address_error_message').text('Address details could not be loaded. Please try again later.').show();
//             updateFooter(); // Still update the footer even if there's an error
//         });
//     }

//     $(document).on('change', '#company_id_quox', loadAddressDetails);
//     $(document).on('change', '#bill_clientid_quox', loadAddressDetails);

//     // // Handle quotation change and load products
//     $(document).on('change', '#quox_id', function () {
//         let quotationId = $(this).val();
//         if (!quotationId) return;

//         $.ajax({
//             url: `/saleorder/get-details/${quotationId}`,
//             type: 'GET',
//             success: function (response) {
//                 if (response.products && response.products.length) {
//                     rows = []; // Clear any previous rows
//                     response.products.forEach(product => {
//                         rows.push({
//                             product_id: product.product_id,
//                             product_name: product.product_name,
//                             uom: product.uom,
//                             price: parseFloat(product.unit_price) || 0,
//                             qty: parseInt(product.quantity) || 1,
//                             gst: parseFloat(product.gst_percent) || 0,
//                             unit_gst: 0,
//                             unit_total: 0,
//                             row_total: 0
//                         });
//                     });
//                     render(); // Re-render the table with loaded products
//                 }
//             },
//             error: function (err) {
//                 console.error('Error loading quotation details:', err);
//             }
//         });
//     });

//     // Initial render
//     render();
// };

//at the sales time we have comented causing error in that
// function loadAddressDetails() {

//     let companyId = $('#company_id_quox').val() || 0;
//     let clientId = $('#bill_clientid_quox').val() || 0;

//     // call API even if one is missing
//     $.get("/sale-order/address-details", {
//         company_id: companyId,
//         client_id: clientId
//     }, function (res) {

//         // --- Company ---
//         if (res.company) {
//             $('#company_address_box')
//                 .html(`<b>Address:</b> ${res.company.address_1}, 
//                     <b>City:</b> ${res.company.city}, 
//                     <b>State:</b> ${res.company.state}`)
//                 .show();

//             window.SO_COMPANY_STATE = res.company.state?.trim() || '';
//         }

//         // --- Client ---
//         if (res.client) {
//             $('#customer_address_box')
//                 .html(`<b>Address:</b> ${res.client.address}, 
//                     <b>City:</b> ${res.client.city}, 
//                     <b>State:</b> ${res.client.state}`)
//                 .show();

//             window.SO_CLIENT_STATE = res.client.state?.trim() || '';
//         }

//         // 🔥 ALWAYS re-evaluate GST UI after state update
//         updateFooter();
//     });
// }

// window.NXSaleorderPaymentSchedule = function () {

//     let rows = [];

//     function today() {
//         let d = new Date();
//         return String(d.getDate()).padStart(2, '0') + '-' +
//                String(d.getMonth() + 1).padStart(2, '0') + '-' +
//                d.getFullYear();
//     }

//     function quotationAmount() {
//         return parseFloat($('#saleOrderAmountQuox').val()) || 0;
//     }

//     function recalc() {
//         let total = 0;
//         rows.forEach(r => total += r.amount);

//         let qAmount = quotationAmount();

//         $('#ps_grand_total').val(total.toFixed(2));
//         $('#payment_schedule_json').val(JSON.stringify(rows));

//         if (qAmount <= 0) {
//             $('#add_payment_row').show();
//             $('#commonModalSubmit').prop('disabled', true);
//             return;
//         }

//         if (total === qAmount) {
//             $('#add_payment_row').hide();
//             $('#commonModalSubmit').prop('disabled', false);
//         } else {
//             $('#add_payment_row').show();
//             $('#commonModalSubmit').prop('disabled', true);
//         }
//     }

//     function render() {
//         let tbody = $('#payment_schedule_table tbody');
//         tbody.empty();

//         rows.forEach((r, i) => {
//             tbody.append(`
//                 <tr>
//                     <td>${i + 1}</td>
//                     <td>
//                         <input type="text"
//                                class="form-control form-control-sm ps-percent"
//                                data-index="${i}"
//                                value="${r.percentage}">
//                     </td>
//                     <td>
//                         <input type="text"
//                                class="form-control form-control-sm"
//                                value="${r.amount.toFixed(2)}"
//                                readonly>
//                     </td>
//                     <td>
//                         <input type="text"
//                                class="form-control form-control-sm pickadate ps-date"
//                                data-index="${i}"
//                                value="${r.date}">
//                     </td>
//                     <td>
//                         <button type="button"
//                                 class="btn btn-sm btn-danger ps-delete"
//                                 data-index="${i}">
//                             ✖
//                         </button>
//                     </td>
//                 </tr>
//             `);
//         });

//         $('.pickadate').datepicker({
//             format: 'dd-mm-yyyy',
//             autoclose: true,
//             todayHighlight: true
//         });
//     }

//     // ADD ROW
//     $('#add_payment_row').off('click').on('click', function () {
//         rows.push({
//             percentage: 0,
//             amount: 0,
//             date: '' 
//         });

//         render();
//         recalc();
//     });

//     // % CHANGE
//     $(document).off('input', '.ps-percent').on('input', '.ps-percent', function () {
//         let i = $(this).data('index');
//         let percent = parseFloat($(this).val()) || 0;

//         rows[i].percentage = percent;
//         rows[i].amount = (quotationAmount() * percent) / 100;

//         render();   // re-render OK here
//         recalc();
//     });


//     // DATE CHANGE (IMPORTANT FIX)
//     $(document).off('changeDate', '.ps-date')
//     .on('changeDate', '.ps-date', function (e) {

//         let i = $(this).data('index');

//         // format as dd-mm-yyyy
//         let d = e.date;
//         let day   = String(d.getDate()).padStart(2, '0');
//         let month = String(d.getMonth() + 1).padStart(2, '0');
//         let year  = d.getFullYear();

//         rows[i].date = `${day}-${month}-${year}`;

//         recalc();
//     });


//     // DELETE
//     $(document).off('click', '.ps-delete').on('click', '.ps-delete', function () {
//         let i = $(this).data('index');
//         rows.splice(i, 1);
//         render();
//         recalc();
//     });

//     recalc();
// };



//------------------------------------test--------------------------//////////


// window.NXSaleorderPaymentSchedule = function () {

//     let rows = [];

//     function quotationAmount() {
//         return parseFloat($('#quotationAmountQuox').val()) || 0;
//     }

//     function totalPercentage(exceptIndex = null) {
//         return rows.reduce((sum, r, i) => {
//             if (i === exceptIndex) return sum;
//             return sum + (parseFloat(r.percentage) || 0);
//         }, 0);
//     }

//     function recalc() {
//         let totalAmount = rows.reduce((sum, r) => sum + r.amount, 0);
//         let qAmount = quotationAmount();

//         $('#ps_grand_total').val(totalAmount.toFixed(2));
//         $('#payment_schedule_json').val(JSON.stringify(rows));

//         $('#ps_warning').hide();

//         if (qAmount <= 0) {
//             $('#commonModalSubmit').prop('disabled', true);
//             $('#add_payment_row').show();
//             return;
//         }

//         if (totalAmount > qAmount) {
//             $('#ps_warning')
//                 .text('Payment schedule amount cannot exceed Sale Order amount.')
//                 .show();
//             $('#commonModalSubmit').prop('disabled', true);
//             return;
//         }

//         if (totalAmount === qAmount) {
//             $('#add_payment_row').hide();
//             $('#commonModalSubmit').prop('disabled', false);
//         } else {
//             $('#add_payment_row').show();
//             $('#commonModalSubmit').prop('disabled', true);
//         }
//     }

//     function render() {
//         let tbody = $('#payment_schedule_table tbody');
//         tbody.empty();

//         rows.forEach((r, i) => {
//             tbody.append(`
//                 <tr>
//                     <td>${i + 1}</td>
//                     <td>
//                         <input type="text"
//                                class="form-control form-control-sm ps-percent"
//                                data-index="${i}"
//                                value="${r.percentage}">
//                     </td>
//                     <td>
//                         <input type="text"
//                                class="form-control form-control-sm"
//                                value="${r.amount.toFixed(2)}"
//                                readonly>
//                     </td>
//                     <td>
//                         <input type="text"
//                                class="form-control form-control-sm pickadate ps-date"
//                                data-index="${i}"
//                                value="${r.date || ''}">
//                     </td>
//                     <td>
//                         <button type="button"
//                                 class="btn btn-sm btn-danger ps-delete"
//                                 data-index="${i}">✖</button>
//                     </td>
//                 </tr>
//             `);
//         });

//         $('.pickadate').datepicker({
//             format: 'dd-mm-yyyy',
//             autoclose: true,
//             todayHighlight: true
//         });
//     }

//     // ADD ROW
//     $('#add_payment_row').off('click').on('click', function () {
//         rows.push({ percentage: '', amount: 0, date: '' });
//         render();
//         recalc();
//     });

//     // % INPUT (NO RE-RENDER HERE ❗)
//     $(document).off('input', '.ps-percent').on('input', '.ps-percent', function () {

//         let i = $(this).data('index');
//         let percent = parseFloat(this.value) || 0;
//         if (isNaN(percent) || percent < 0) percent = 0;

//         let qAmount = quotationAmount();
//         let amount = (qAmount * percent) / 100;

//         let existingTotal = totalPercentage(i);

//         if (existingTotal + percent > 100) {
//             $('#ps_warning')
//                 .text('The total percentage must not be more than 100% of the sales order amount')
//                 .show();
//             this.value = rows[i].percentage;
//             return;
//         }

//         rows[i].percentage = percent;
//         rows[i].amount = (quotationAmount() * percent) / 100;

//         $(this).closest('tr').find('td:eq(2) input').val(amount.toFixed(2));

//         recalc();
//     });

//     // DATE CHANGE
//     $(document).off('changeDate', '.ps-date')
//         .on('changeDate', '.ps-date', function (e) {

//             let i = $(this).data('index');
//             let d = e.date;

//             rows[i].date =
//                 String(d.getDate()).padStart(2, '0') + '-' +
//                 String(d.getMonth() + 1).padStart(2, '0') + '-' +
//                 d.getFullYear();

//             recalc();
//         });

//     // DELETE
//     $(document).off('click', '.ps-delete').on('click', '.ps-delete', function () {
//         rows.splice($(this).data('index'), 1);
//         render();
//         recalc();
//     });

//     recalc();
// };

/****************************************************
 *  PAYMENT SCHEDULE MODULE (FULL + UPDATED)
 ****************************************************/
// window.NXSaleorderPaymentSchedule = function () {

//     let rows = [];
// function formatDateYMDToDMY(dateStr) {
//     if (!dateStr) return "";
//     let parts = dateStr.split("-");
//     if (parts.length !== 3) return dateStr;
//     return parts[2] + "-" + parts[1] + "-" + parts[0];
// }

//     /***********************
//      * LOAD EXISTING SCHEDULE
//      ***********************/
//     window.NXSaleorderPaymentScheduleLoad = function (list) {
//         console.log(list);
//         rows = list.map(item => ({
//             percentage: parseFloat(item.amount_percentage) || 0,
//             amount: parseFloat(item.amount) || 0,
//             date: formatDateYMDToDMY(item.payment_date)  // convert DB → UI
//         }));

//         render();
//         recalc();
//     };

//     // function saleOrderAmount() {
//     //     return parseFloat($('#saleOrderAmountQuox').val()) || 0;
//     // }
//     function saleOrderAmount() {

//     // 1️⃣ Sale Order Page
//     let so = parseFloat($('#saleOrderAmountQuox').val());
//     if (!isNaN(so) && so > 0) return so;

//     // 2️⃣ Quotation Page (your quotation amount field)
//     let qo = parseFloat($('#quotationAmountQuox').val());
//     if (!isNaN(qo) && qo > 0) return qo;

//     // 3️⃣ Any other page fallback
//     return 0;
// }


//     function totalPercentage(exceptIndex = null) {
//         return rows.reduce((sum, r, i) => {
//             if (i === exceptIndex) return sum;
//             return sum + (parseFloat(r.percentage) || 0);
//         }, 0);
//     }

//     function recalc() {
//         let totalAmount = rows.reduce((sum, r) => sum + r.amount, 0);
//         let qAmount = saleOrderAmount();

//         $('#ps_grand_total').val(totalAmount.toFixed(2));
//         $('#payment_schedule_json').val(JSON.stringify(rows));
//         $('#ps_warning').hide();

//         if (qAmount <= 0) {
//             $('#commonModalSubmit').prop('disabled', true);
//             $('#add_payment_row').show();
//             return;
//         }

//         if (totalAmount > qAmount) {
//             $('#ps_warning')
//                 .text('Payment schedule amount cannot exceed Sale Order amount.')
//                 .show();
//             $('#commonModalSubmit').prop('disabled', true);
//             return;
//         }

//         if (totalAmount === qAmount) {
//             $('#add_payment_row').hide();
//             $('#commonModalSubmit').prop('disabled', false);
//         } else {
//             $('#add_payment_row').show();
//             $('#commonModalSubmit').prop('disabled', true);
//         }
//     }

//     function render() {
//         let tbody = $('#payment_schedule_table tbody');
//         tbody.empty();

//         rows.forEach((r, i) => {
//             tbody.append(`
//                 <tr>
//                     <td>${i + 1}</td>
//                     <td>
//                         <input type="text"
//                                class="form-control form-control-sm ps-percent"
//                                data-index="${i}"
//                                value="${r.percentage}">
//                     </td>
//                     <td>
//                         <input type="text"
//                                class="form-control form-control-sm"
//                                value="${r.amount.toFixed(2)}"
//                                readonly>
//                     </td>
//                     <td>
//                         <input type="text"
//                                class="form-control form-control-sm pickadate ps-date"
//                                data-index="${i}"
//                                value="${r.date || ''}">
//                     </td>
//                     <td>
//                         <button type="button"
//                                 class="btn btn-sm btn-danger ps-delete"
//                                 data-index="${i}">✖</button>
//                     </td>
//                 </tr>
//             `);
//         });

//         $('.pickadate').datepicker({
//             format: 'dd-mm-yyyy',
//             autoclose: true,
//             todayHighlight: true
//         });
//     }

//     // ADD ROW
//     $('#add_payment_row').off('click').on('click', function () {
//         rows.push({ percentage: '', amount: 0, date: '' });
//         render();
//         recalc();
//     });

//     // % INPUT
//     $(document).off('input', '.ps-percent').on('input', '.ps-percent', function () {
//         let i = $(this).data('index');
//         let percent = parseFloat(this.value) || 0;
//         if (percent < 0) percent = 0;

//         let qAmount = saleOrderAmount();
//         let amount = (qAmount * percent) / 100;

//         let existing = totalPercentage(i);
//         if (existing + percent > 100) {
//             $('#ps_warning')
//                 .text('The total percentage must not be more than 100%.')
//                 .show();

//             this.value = rows[i].percentage;
//             return;
//         }

//         rows[i].percentage = percent;
//         rows[i].amount = amount;

//         $(this).closest('tr').find('td:eq(2) input').val(amount.toFixed(2));

//         recalc();
//     });

//     // DATE PICK
//     $(document).off('changeDate', '.ps-date')
//         .on('changeDate', '.ps-date', function (e) {
//             let i = $(this).data('index');
//             let d = e.date;

//             rows[i].date =
//                 String(d.getDate()).padStart(2, '0') + '-' +
//                 String(d.getMonth() + 1).padStart(2, '0') + '-' +
//                 d.getFullYear();

//             recalc();
//         });

//     // DELETE ROW
//     $(document).off('click', '.ps-delete').on('click', '.ps-delete', function () {
//         rows.splice($(this).data('index'), 1);
//         render();
//         recalc();
//     });

//     $('#saleOrderAmountQuox').on('input', function () {
//         recalc();
//     });

//     recalc();
//     if (window.payment_schedule) {
//     window.NXSaleorderPaymentScheduleLoad(window.payment_schedule);
// }
// };
window.NXSaleorderPaymentSchedule = function () {

    let rows = [];

    function formatDateYMDToDMY(dateStr) {
        if (!dateStr) return "";
        let parts = dateStr.split("-");
        if (parts.length !== 3) return dateStr;
        return parts[2] + "-" + parts[1] + "-" + parts[0];
    }

    /***********************
     * LOAD EXISTING SCHEDULE
     ***********************/
    window.NXSaleorderPaymentScheduleLoad = function (list) {

        rows = list.map(item => ({
            percentage: parseFloat(item.amount_percentage) || 0,
            amount: parseFloat(item.amount) || 0,
            date: formatDateYMDToDMY(item.payment_date),
            description: item.description || '',
            milestone: item.milestone || ''
        }));

        render();
        recalc();
    };

    function saleOrderAmount() {

        let so = parseFloat($('#saleOrderAmountQuox').val());
        if (!isNaN(so) && so > 0) return so;

        let qo = parseFloat($('#quotationAmountQuox').val());
        if (!isNaN(qo) && qo > 0) return qo;

        return 0;
    }

    function totalPercentage(exceptIndex = null) {
        return rows.reduce((sum, r, i) => {
            if (i === exceptIndex) return sum;
            return sum + (parseFloat(r.percentage) || 0);
        }, 0);
    }

    function recalc() {

        let totalAmount = rows.reduce((sum, r) => sum + r.amount, 0);
        let qAmount = saleOrderAmount();

        $('#ps_grand_total').val(totalAmount.toFixed(2));
        $('#payment_schedule_json').val(JSON.stringify(rows));
        $('#ps_warning').hide();

        if (qAmount <= 0) {
            $('#commonModalSubmit').prop('disabled', true);
            $('#add_payment_row').show();
            return;
        }

        if (totalAmount > qAmount) {
            $('#ps_warning')
                .text('Payment schedule amount cannot exceed Sale Order amount.')
                .show();
            $('#commonModalSubmit').prop('disabled', true);
            return;
        }

        if (totalAmount === qAmount) {
            $('#add_payment_row').hide();
            $('#commonModalSubmit').prop('disabled', false);
        } else {
            $('#add_payment_row').show();
            $('#commonModalSubmit').prop('disabled', true);
        }
    }

    function render() {

        let tbody = $('#payment_schedule_table tbody');
        tbody.empty();

        rows.forEach((r, i) => {

            tbody.append(`
                <tr>
                    <td>${i + 1}</td>

                    <td>
                        <input type="text"
                               class="form-control form-control-sm ps-percent"
                               data-index="${i}"
                               value="${r.percentage}">
                    </td>

                    <td>
                        <input type="text"
                               class="form-control form-control-sm"
                               value="${r.amount.toFixed(2)}"
                               readonly>
                    </td>

                    <!-- DESCRIPTION -->
                    <td>
                        <input type="text"
                               class="form-control form-control-sm ps-description"
                               data-index="${i}"
                               value="${r.description}">
                    </td>

                    <!-- MILESTONE -->
                    <td>
                        <input type="text"
                               class="form-control form-control-sm ps-milestone"
                               data-index="${i}"
                               value="${r.milestone}">
                    </td>

                    <!-- DATE (Hidden) -->
                    <td class="d-none">
                        <input type="text"
                               class="form-control form-control-sm pickadate ps-date"
                               data-index="${i}"
                               value="${r.date || ''}">
                    </td>

                    <td>
                        <button type="button"
                                class="btn btn-sm btn-danger ps-delete"
                                data-index="${i}">✖</button>
                    </td>
                </tr>
            `);
        });

        $('.pickadate').datepicker({
            format: 'dd-mm-yyyy',
            autoclose: true,
            todayHighlight: true
        });
    }

    // ADD ROW
    $('#add_payment_row').off('click').on('click', function () {
        rows.push({
            percentage: '',
            amount: 0,
            date: '',
            description: '',
            milestone: ''
        });
        render();
        recalc();
    });

    // % INPUT
    $(document).off('input', '.ps-percent').on('input', '.ps-percent', function () {

        let i = $(this).data('index');
        let percent = parseFloat(this.value) || 0;
        if (percent < 0) percent = 0;

        let qAmount = saleOrderAmount();
        let amount = (qAmount * percent) / 100;

        let existing = totalPercentage(i);
        if (existing + percent > 100) {

            $('#ps_warning')
                .text('The total percentage must not be more than 100%.')
                .show();

            this.value = rows[i].percentage;
            return;
        }

        rows[i].percentage = percent;
        rows[i].amount = amount;

        $(this).closest('tr').find('td:eq(2) input').val(amount.toFixed(2));

        recalc();
    });

    // DESCRIPTION INPUT
    $(document).off('input', '.ps-description').on('input', '.ps-description', function () {
        let i = $(this).data('index');
        rows[i].description = $(this).val();
        recalc();
    });

    // MILESTONE INPUT
    $(document).off('input', '.ps-milestone').on('input', '.ps-milestone', function () {
        let i = $(this).data('index');
        rows[i].milestone = $(this).val();
        recalc();
    });

    // DATE PICK (still active but hidden)
    $(document).off('changeDate', '.ps-date')
        .on('changeDate', '.ps-date', function (e) {
            let i = $(this).data('index');
            let d = e.date;

            rows[i].date =
                String(d.getDate()).padStart(2, '0') + '-' +
                String(d.getMonth() + 1).padStart(2, '0') + '-' +
                d.getFullYear();

            recalc();
        });

    // DELETE ROW
    $(document).off('click', '.ps-delete').on('click', '.ps-delete', function () {
        rows.splice($(this).data('index'), 1);
        render();
        recalc();
    });

    $('#saleOrderAmountQuox').on('input', function () {
        recalc();
    });

    recalc();

    if (window.payment_schedule) {
        window.NXSaleorderPaymentScheduleLoad(window.payment_schedule);
    }
};
/**
 * ===========================================================
 * 3️⃣ QUOTATION DETAILS LOADER — AFTER PRODUCT MANAGER
 * ===========================================================
 */


/****************************************************
 *  GLOBAL PRODUCT MANAGEMENT + QUOTATION HANDLING
 ****************************************************/
window.rows = [];              // <— Shared between both modules
window.companyAddress = {};
window.clientAddress = {};
window.SO_COMPANY_STATE = "";
window.SO_CLIENT_STATE = "";

function fillTinyMCE(selector, value) {
    let id = selector.replace("#", ""); // remove # from selector

    if (tinymce.get(id)) {
        tinymce.get(id).setContent(value || "");
    } else {
        // In case TinyMCE loads slightly later
        setTimeout(() => {
            if (tinymce.get(id)) {
                tinymce.get(id).setContent(value || "");
            }
        }, 300);
    }
}
/****************************************************
 * RUN ADDRESS LOAD WHEN USER SELECTS MANUALLY in sales 
 ****************************************************/

// When Company is changed manually
$(document).on("change", "#company_id_quox", function () {

    // Clear stored address if user changes manually
    window.companyAddress = null;

    loadAddressDetails();
});

// When Customer is changed manually
$(document).on("change", "#bill_clientid_quox", function () {

    // Clear stored address so it will refetch
    window.clientAddress = null;

    loadAddressDetails();
});

/****************************************************
 *  SALE ORDER CREATE (QUOTATION LOADING + CUSTOMER)
 ****************************************************/
window.NXSaleorderCreate = function () {

    $(document).on("change", "#quox_id", function () {
        let quotationId = $(this).val();
        if (!quotationId) return;

        $.ajax({
            url: `/saleorder/get-details/${quotationId}`,
            type: "GET",
            success: function (response) {
                console.log("Loaded Quotation Details:", response);

                /*******************************
                 * FIXED — FILL CUSTOMER FIELD
                 *******************************/
                if (response.customer && response.customer.id) {

                    let option = new Option(
                        response.customer.text,       // correct field
                        response.customer.id,         // correct field
                        true,
                        true
                    );

                    $("#bill_clientid_quox")
                        .append(option)
                        .trigger("change");

                    /*******************************
                     * FIXED — SET COMPANY ID
                     *******************************/
                    if (response.customer.company_id) {
                        $("#company_id_quox")
                            .val(response.customer.company_id)
                            .trigger("change");
                    }

                    // store address data
                    window.companyAddress = response.company || {};
                    window.clientAddress = response.client || {};

                    loadAddressDetails();
                }

                /*******************************
                 * FILL OTHER DOM FIELDS
                 *******************************/
                if (response.dom_html) {
                    response.dom_html.forEach(item => {
                        if (item.value !== null && item.value !== undefined) {

                            // if ($(item.selector).is("input, select, textarea")) {
                            //     $(item.selector).val(item.value);
                            // } else {
                            //     $(item.selector).html(item.value);
                            // }
                            // If it's TinyMCE textarea
                            if ($(item.selector).hasClass("tinymce-textarea")) {
                                fillTinyMCE(item.selector, item.value);
                            }
                            // Normal input/select/textarea
                            else if ($(item.selector).is("input, select, textarea")) {
                                $(item.selector).val(item.value);
                            }
                            // Normal HTML elements
                            else {
                                $(item.selector).html(item.value);
                            }

                            // Format dates for datepicker
                            if (item.selector === "#bill_date_add_edit") {
                                $('input[name="bill_date_add_edit"]').val(
                                    new Date(item.value).toLocaleDateString("en-GB")
                                );
                            }
                            if (item.selector === "#bill_expiry_date_add_edit") {
                                $('input[name="bill_expiry_date_add_edit"]').val(
                                    new Date(item.value).toLocaleDateString("en-GB")
                                );
                            }
                        }
                    });
                }

                /*******************************
                 * FIXED — LOAD PRODUCTS
                 *******************************/
                window.rows = (response.products || []).map(product => ({
                    product_id: product.product_id,
                    product_name: product.product_name,
                    uom: product.uom,
                    price: parseFloat(product.unit_price) || 0,
                    qty: parseInt(product.quantity) || 1,
                    gst: parseFloat(product.gst_percent) || 0,
                    unit_gst: 0,
                    unit_total: 0,
                    row_total: 0
                }));

                window.NXSaleorderProductManage();
  

                loadAddressDetails();
                              if (response.payment_schedules && window.NXSaleorderPaymentScheduleLoad) {
    window.NXSaleorderPaymentScheduleLoad(response.payment_schedules);
}
initParaDynamicSystem();
            },
            error: function (err) {
                console.error("Error fetching quotation:", err);
            }
        });
    });
};


/****************************************************
 *  ADDRESS LOADING (COMPANY + CLIENT)
 ****************************************************/
function loadAddressDetails() {

    let companyId = $('#company_id_quox').val();
    let clientId = $('#bill_clientid_quox').val();

    if (!companyId || !clientId) return;

    /************************************************
     * FIXED — USE ALREADY RECEIVED ADDRESS DATA
     ************************************************/
    if (window.companyAddress && window.clientAddress) {

        // COMPANY BOX
        $('#company_address_box').html(`
            <b>Address:</b> ${window.companyAddress.address_1 || 'N/A'}, 
            <b>City:</b> ${window.companyAddress.city || 'N/A'}, 
            <b>State:</b> ${window.companyAddress.state || 'N/A'}
        `).show();

        // CLIENT BOX
        $('#customer_address_box').html(`
            <b>Address:</b> ${window.clientAddress.address || 'N/A'}, 
            <b>City:</b> ${window.clientAddress.city || 'N/A'}, 
            <b>State:</b> ${window.clientAddress.state || 'N/A'}
        `).show();

        window.SO_COMPANY_STATE = window.companyAddress.state || "";
        window.SO_CLIENT_STATE = window.clientAddress.state || "";

        if (typeof updateFooter === "function") updateFooter();
        return;
    }

    /************************************************
     * IF NOT STORED — FETCH FROM SERVER
     ************************************************/
    $.get("/sale-order/address-details", { company_id: companyId, client_id: clientId })
        .done(function (res) {

            window.companyAddress = res.company || {};
            window.clientAddress = res.client || {};

            window.SO_COMPANY_STATE = res.company?.state || "";
            window.SO_CLIENT_STATE = res.client?.state || "";

            loadAddressDetails(); // Re-render boxes
        });
}



/****************************************************
 *  PRODUCT MANAGEMENT MODULE (TABLE + TOTALS)
 ****************************************************/

window.NXSaleorderProductManage = function () {

    // GLOBAL rows (required)
    if (!window.rows) window.rows = [];

    // -----------------------------
    // Calculate Row Totals
    // -----------------------------
    function recalcRow(r) {
        r.unit_gst = (r.price * r.gst) / 100;
        r.unit_total = r.price + r.unit_gst;
        r.row_total = r.unit_total * r.qty;
    }

    // -----------------------------
    // Footer Totals + GST Split
    // -----------------------------
    window.updateFooter = function () {
        let totalGst = 0;
        let grand = 0;

        window.rows.forEach(r => {
            recalcRow(r);
            totalGst += r.unit_gst * r.qty;
            grand += r.row_total;
        });

        let cState = (window.SO_COMPANY_STATE || "").toLowerCase();
        let uState = (window.SO_CLIENT_STATE || "").toLowerCase();
        let same = (cState && uState && cState === uState);

        $("#cgst_row,#sgst_row,#igst_row").hide();

        if (totalGst > 0) {
            if (same) {
                let half = totalGst / 2;
                $("#cgst_row,#sgst_row").show();
                $("#cgst_amount,#sgst_amount").val(half.toFixed(2));
            } else {
                $("#igst_row").show();
                $("#igst_amount").val(totalGst.toFixed(2));
            }
        }

        $("#grand_total").val(grand.toFixed(2));
        $("#saleOrderAmountQuox").val(grand.toFixed(2));
        $("#products_json").val(JSON.stringify(window.rows));
    };

    // -----------------------------
    // FULL RENDER (initial only)
    // -----------------------------
    function render() {
        let tbody = $("#products_table tbody");
        tbody.empty();

        if (!window.rows.length) {
            tbody.html(`<tr><td colspan="7" class="text-center">No products</td></tr>`);
            updateFooter();
            return;
        }

        window.rows.forEach((r, i) => {
            recalcRow(r);

            tbody.append(`
                <tr data-index="${i}">
                    <td>
                        <select class="form-control form-control-sm product-select" data-index="${i}">
                            <option value="">Select</option>
                            ${window.PRODUCTS.map(p => `
                                <option value="${p.product_id}"
                                    data-name="${p.product_name}"
                                    data-uom="${p.std_uom}"
                                    data-price="${p.sell_p}"
                                    ${p.product_id == r.product_id ? "selected" : ""}>
                                    ${p.product_name}
                                </option>
                            `).join("")}
                        </select>
                    </td>

                    <!-- Editable UOM (fixed) -->
                    <td>
                        <input type="text" class="form-control form-control-sm uom-input"
                               data-index="${i}" value="${r.uom}">
                    </td>

                    <td>
                        <input type="number" class="form-control form-control-sm price"
                               data-index="${i}" value="${r.price}">
                    </td>

                    <td>
                        <select class="form-control form-control-sm gst" data-index="${i}">
                            <option value="0">0%</option>
                            ${window.GST.map(g => `
                                <option value="${g.gst}" ${g.gst == r.gst ? "selected" : ""}>${g.gst}%</option>
                            `).join("")}
                        </select>
                    </td>

                    <td>
                        <input type="number" class="form-control form-control-sm qty"
                               data-index="${i}" value="${r.qty}">
                    </td>

                    <td class="row-total">${r.row_total.toFixed(2)}</td>

                    <td>
                        <button type="button" class="btn btn-danger btn-sm del" data-index="${i}">✖</button>
                    </td>
                </tr>
            `);
        });

        updateFooter();
    }

    // -----------------------------
    // UPDATE ONLY ONE ROW (NO FULL RERENDER)
    // -----------------------------
    function updateRow(i) {
        let r = window.rows[i];
        let tr = $(`#products_table tbody tr[data-index="${i}"]`);

        if (!tr.length) return;

        recalcRow(r);

        tr.find(".price").val(r.price);
        tr.find(".qty").val(r.qty);
        tr.find(".uom-input").val(r.uom);
        tr.find(".gst").val(r.gst);
        tr.find(".row-total").text(r.row_total.toFixed(2));

        updateFooter();
    }

    // -----------------------------
    // EVENTS
    // -----------------------------

    // ADD ROW
    $("#addProductRow").off().on("click", function () {
        window.rows.push({
            product_id: "",
            product_name: "",
            uom: "",
            price: 0,
            qty: 1,
            gst: 0,
            unit_gst: 0,
            unit_total: 0,
            row_total: 0
        });
        render();
    });

    // PRODUCT SELECT
    $(document).off("change", ".product-select").on("change", ".product-select", function () {
        let i = $(this).data("index");
        let o = $("option:selected", this);

        let r = window.rows[i];
        r.product_id = o.val();
        r.product_name = o.data("name");
        r.uom = o.data("uom");
        r.price = parseFloat(o.data("price")) || 0;

        updateRow(i);
    });

    // UOM Editable
    $(document).off("input", ".uom-input").on("input", ".uom-input", function () {
        let i = $(this).data("index");
        window.rows[i].uom = $(this).val();
        updateRow(i);
    });

    // PRICE & QTY (cursor preserved)
    $(document).off("input", ".price,.qty").on("input", ".price,.qty", function () {
        let input = this;
        let i = $(this).data("index");
        let pos = input.selectionStart;

        let r = window.rows[i];
        let tr = $(this).closest("tr");

        r.price = parseFloat(tr.find(".price").val()) || 0;
        r.qty   = parseFloat(tr.find(".qty").val()) || 0;

        updateRow(i);

        input.setSelectionRange(pos, pos);
    });

    // GST
    $(document).off("change", ".gst").on("change", ".gst", function () {
        let i = $(this).data("index");
        window.rows[i].gst = parseFloat($(this).val()) || 0;
        updateRow(i);
    });

    // DELETE
    $(document).off("click", ".del").on("click", ".del", function () {
        let i = $(this).data("index");
        window.rows.splice(i, 1);
        render();
    });

    // INIT
    render();
};



window.initParaDynamicSystem = function () {

    let paraIndex = 0;

    $("#add_para_btn").off().on("click", function () {
        paraIndex++;

        let textareaId = `para_dynamic_${paraIndex}`;

        let newBlock = `
            <div class="para-block mt-2" id="block_${paraIndex}">
                <textarea id="${textareaId}" class="para-dynamic" name="para_group[]"></textarea>
            </div>
        `;

        $("#para_container").append(newBlock);

        setTimeout(() => {
            tinymce.init({
                selector: `#${textareaId}`,
                height: 150,
                menubar: false,
                branding: false
            });
        }, 150);
    });

    $("form").off("submit.paraMerge").on("submit.paraMerge", function () {
        let merged = "";

        $(".para-dynamic").each(function () {
            let id = $(this).attr("id");

            if (tinymce.get(id)) {
                let content = tinymce.get(id).getContent();
                if (content.trim() !== "") {
                    merged += content + "<br><br>";
                }
            }
        });

        $("#para_merged").val(merged);
    });
};
$(document).ready(function () {
    initParaDynamicSystem(); // works even without loading quotation
});



// window.updateInvoiceTotals = function () {

//     let subTotal = parseFloat($('#grand_total').val()) || 0;

//     // GST handling
//     let gstChecked = $('#gst_checkbox').is(':checked');
//     let gstPercent = parseFloat($('#gst_percent').val()) || 0;

//     let gstAmount = 0;
//     if (gstChecked) {
//         gstAmount = (subTotal * gstPercent) / 100;
//         $('#gst_amount').val(gstAmount.toFixed(2));
//         $('#gst_section').show();
//     } else {
//         $('#gst_amount').val('0.00');
//         $('#gst_section').hide();
//     }

//     let finalTotal = subTotal + gstAmount;

//     // Set values
//     $('#invoice_sub_total').val(subTotal.toFixed(2));
//     $('#invoice_amount').val(finalTotal.toFixed(2));
// };

// window.NXQuotationInlineEdit = function () {

//     // remove previous handlers to avoid duplication
//     $(document).off('click', '.inline-edit-trigger');
//     $(document).off('click', '.inline-edit-save');
//     $(document).off('click', '.inline-edit-cancel');

//     // when pencil clicked -> replace display span with input (or textarea)
//     $(document).on('click', '.inline-edit-trigger', function (e) {
//         e.preventDefault();
//         var $btn = $(this);
//         var field = $btn.data('field');
//         var id = $btn.data('id');

//         var $span = $('#quo_field_' + field);
//         if (!$span.length) return;

//         // prevent double editors
//         if ($span.data('editing')) return;
//         $span.data('editing', true);

//         var current = $span.html();
//         // try to decode html entities / br
//         current = current.replace(/<br\s*\/?>/gi, '\n').replace(/&nbsp;/g, ' ');

//         var inputHtml;
//         if (field === 'q_notes') {
//             inputHtml = '<textarea class="form-control inline-edit-input" rows="4">' + $('<div/>').html(current).text() + '</textarea>';
//         } else if (['quotation_amount', 'total_item_amount', 'gst'].indexOf(field) !== -1) {
//             // numeric fields
//             var numeric = $('<div/>').html(current).text().replace(/[^\d\.\-]/g, '');
//             inputHtml = '<input type="text" class="form-control inline-edit-input" value="' + numeric + '">';
//         } else {
//             inputHtml = '<input type="text" class="form-control inline-edit-input" value="' + $('<div/>').html(current).text() + '">';
//         }

//         var actionHtml = ' <button class="btn btn-sm btn-primary inline-edit-save" data-field="' + field + '" data-id="' + id + '">Save</button> ' +
//             '<button class="btn btn-sm btn-secondary inline-edit-cancel">Cancel</button>';

//         $span.data('old', current);
//         $span.html(inputHtml + actionHtml);
//         $span.find('.inline-edit-input').focus();
//     });

//     // cancel
//     $(document).on('click', '.inline-edit-cancel', function (e) {
//         e.preventDefault();
//         var $btn = $(this);
//         var $span = $btn.closest('span');
//         var old = $span.data('old') || '';
//         $span.html(old);
//         $span.data('editing', false);
//     });

//     // save
//     $(document).on('click', '.inline-edit-save', function (e) {
//         e.preventDefault();
//         var $btn = $(this);
//         var field = $btn.data('field');
//         var id = $btn.data('id');
//         var $span = $('#quo_field_' + field);
//         var val = $span.find('.inline-edit-input').val();

//         // show loading maybe
//         $btn.prop('disabled', true).text('Saving...');

//         $.ajax({
//             url: '/quo/update-field',
//             type: 'POST',
//             dataType: 'json',
//             data: {
//                 quotation_id: id,
//                 field: field,
//                 value: val,
//                 _token: $('meta[name="csrf-token"]').attr('content') // ensure meta tag exists
//             },
//             success: function (response) {
//                 // response.dom_html may replace the field
//                 if (response.dom_html) {
//                     response.dom_html.forEach(function (item) {
//                         if (item.selector && item.value !== undefined) {
//                             $(item.selector).html(item.value);
//                         }
//                     });
//                 }

//                 // notification (optional)
//                 if (response.notification && response.notification.value) {
//                     // your app might have a notification function, fallback to alert
//                     if (typeof nxShowNotification !== 'undefined') {
//                         nxShowNotification(response.notification);
//                     } else {
//                         // minimal notification
//                         console.log(response.notification.value);
//                     }
//                 }
//             },
//             error: function (xhr) {
//                 var msg = 'Update failed';
//                 if (xhr.responseJSON && xhr.responseJSON.notification) msg = xhr.responseJSON.notification.value;
//                 alert(msg);
//             },
//             complete: function () {
//                 // reset
//                 $btn.prop('disabled', false).text('Save');
//                 $span.data('editing', false);
//             }
//         });
//     });
// };

$(document).ready(function() {
    window.NXQuotationInlineEdit = function () {
        $(document).off('click', '.inline-edit-trigger');
        $(document).off('click', '.inline-edit-save');
        $(document).off('click', '.inline-edit-cancel');

        // When pencil clicked -> replace display span with input (or textarea)
        $(document).on('click', '.inline-edit-trigger', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var field = $btn.data('field');
            var id = $btn.data('id');

            var $span = $('#quo_field_' + field);
            if (!$span.length) return;

            // Prevent double editors
            if ($span.data('editing')) return;
            $span.data('editing', true);

            var current = $span.html(); // Get the current display value
            var originalContent = $span.data('original'); // Get the original content (HTML with tags)

            // For editing, use the original content (with HTML tags)
            var inputHtml;
            if (field === 'q_notes' || field === 'scoop' || field === 'term_condition' || field === 'paras') {
                inputHtml = '<textarea class="form-control inline-edit-input tinymce-textarea" rows="4">' + originalContent + '</textarea>';
            } else if (['quotation_amount', 'total_item_amount', 'gst'].indexOf(field) !== -1) {
                var numeric = $('<div/>').html(current).text().replace(/[^\d\.\-]/g, '');
                inputHtml = '<input type="text" class="form-control inline-edit-input" value="' + numeric + '">';
            } else {
                inputHtml = '<input type="text" class="form-control inline-edit-input" value="' + $('<div/>').html(current).text() + '">';
            }

            var actionHtml = ' <button class="btn btn-sm btn-primary inline-edit-save" data-field="' + field + '" data-id="' + id + '">Save</button> ' +
                '<button class="btn btn-sm btn-secondary inline-edit-cancel">Cancel</button>';

            $span.data('old', current);
            $span.html(inputHtml + actionHtml);
            $span.find('.inline-edit-input').focus();

            // Initialize TinyMCE for specific fields
            if (field === 'q_notes' || field === 'scoop' || field === 'term_condition' || field === 'paras') {
                setTimeout(function () {
                    tinymce.init({
                        selector: '.tinymce-textarea',
                        menubar: false,
                        statusbar: false,
                        toolbar: 'undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link',
                        setup: function (editor) {
                            editor.on('change', function () {
                                editor.save(); // Update the textarea content with the new content
                            });
                        }
                    });
                }, 100); // Delay initialization to make sure the page is fully loaded
            }
        });

        // Cancel edit
        $(document).on('click', '.inline-edit-cancel', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var $span = $btn.closest('span');
            var old = $span.data('old') || '';
            $span.html(old);
            $span.data('editing', false);

            // Destroy TinyMCE instance if it's initialized
            if ($span.find('.tinymce-textarea').length) {
                tinymce.remove($span.find('.tinymce-textarea')[0]);
            }
        });

        // Save edit
        $(document).on('click', '.inline-edit-save', function (e) {
            e.preventDefault();
            var $btn = $(this);
            var field = $btn.data('field');
            var id = $btn.data('id');
            var $span = $('#quo_field_' + field);
            var val;

            // Get value from TinyMCE if it's initialized
            if ($span.find('.tinymce-textarea').length) {
                val = tinymce.get($span.find('.tinymce-textarea').attr('id')).getContent();
            } else {
                val = $span.find('.inline-edit-input').val();
            }

            // Show loading
            $btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: '/quo/update-field',
                type: 'POST',
                dataType: 'json',
                data: {
                    quotation_id: id,
                    field: field,
                    value: val,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.dom_html) {
                        response.dom_html.forEach(function (item) {
                            if (item.selector && item.value !== undefined) {
                                $(item.selector).html(item.value);
                            }
                        });
                    }
                },
                error: function (xhr) {
                    alert('Update failed');
                },
                complete: function () {
                    $btn.prop('disabled', false).text('Save');
                    $span.data('editing', false);

                    // Destroy TinyMCE if initialized
                    if ($span.find('.tinymce-textarea').length) {
                        tinymce.remove($span.find('.tinymce-textarea')[0]);
                    }
                }
            });
        });
    };
});
$(document).ready(function () {

    window.NXSaleorderInlineEdit = function () {

        $(document).off('click', '.sale-inline-edit-trigger');
        $(document).off('click', '.sale-inline-edit-save');
        $(document).off('click', '.sale-inline-edit-cancel');

        // Open editor
        $(document).on('click', '.sale-inline-edit-trigger', function (e) {
            e.preventDefault();

            var $btn = $(this);
            var field = $btn.data('field');
            var id = $btn.data('id');

            var $span = $('#sale_field_' + field);
            if (!$span.length) return;

            if ($span.data('editing')) return;
            $span.data('editing', true);

            var current = $span.html();
            var originalContent = $span.data('original');

            var inputHtml;

            // CKEditor/TinyMCE fields
            if (['q_notes','scoop','term_condition','paras'].includes(field)) {
                inputHtml = '<textarea class="form-control sale-inline-edit-input sale-tinymce" rows="4">'
                    + originalContent +
                    '</textarea>';
            }
            // Numeric fields
            else if (['saleorder_amount','total_item_amount','gst'].includes(field)) {
                var numericVal = $('<div/>').html(current).text().replace(/[^\d\.\-]/g, '');
                inputHtml = '<input type="text" class="form-control sale-inline-edit-input" value="' + numericVal + '">';
            }
            // Normal field
            else {
                inputHtml = '<input type="text" class="form-control sale-inline-edit-input" value="' + $('<div/>').html(current).text() + '">';
            }

            var actionHtml =
                '<button class="btn btn-sm btn-primary sale-inline-edit-save" data-field="' + field + '" data-id="' + id + '">Save</button> ' +
                '<button class="btn btn-sm btn-secondary sale-inline-edit-cancel">Cancel</button>';

            $span.data('old', current);
            $span.html(inputHtml + actionHtml);

            if (['q_notes','scoop','term_condition','paras'].includes(field)) {

                setTimeout(function () {
                    tinymce.init({
                        selector: '.sale-tinymce',
                        menubar: false,
                        statusbar: false,
                        toolbar: 'undo redo | bold italic underline | bullist numlist | alignleft aligncenter alignright',
                        setup: function (editor) {
                            editor.on('change', function () {
                                editor.save();
                            });
                        }
                    });
                }, 100);
            }
        });


        // Cancel edit
        $(document).on('click', '.sale-inline-edit-cancel', function () {
            var $span = $(this).closest('span');
            $span.html($span.data('old'));
            $span.data('editing', false);

            if ($span.find('.sale-tinymce').length) {
                tinymce.remove($span.find('.sale-tinymce')[0]);
            }
        });


        // Save edit
        $(document).on('click', '.sale-inline-edit-save', function () {

            var $btn = $(this);
            var field = $btn.data('field');
            var id = $btn.data('id');
            var $span = $('#sale_field_' + field);
            var val;

            if ($span.find('.sale-tinymce').length) {
                val = tinymce.get($span.find('.sale-tinymce').attr('id')).getContent();
            } else {
                val = $span.find('.sale-inline-edit-input').val();
            }

            $btn.prop('disabled', true).text('Saving...');

            $.ajax({
                url: '/saleorder/update-field',
                type: 'POST',
                dataType: 'json',
                data: {
                    saleorder_id: id,
                    field: field,
                    value: val,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.dom_html) {
                        response.dom_html.forEach(function (item) {
                            $(item.selector).html(item.value);
                        });
                    }
                },
                error: function () {
                    alert('Update failed');
                },
                complete: function () {
                    $span.data('editing', false);
                    $btn.prop('disabled', false).text('Save');

                    if ($span.find('.sale-tinymce').length) {
                        tinymce.remove($span.find('.sale-tinymce')[0]);
                    }
                }
            });

        });
    };

});

window.NXBillingManage = function () {

    $(document).off('submit', '#quoBillingForm');

    $(document).on('submit', '#quoBillingForm', function (e) {
        e.preventDefault();

        var $form = $(this);
        var url = $form.data('url') || $form.attr('action');
        var ajaxType = ($form.data('ajax-type') || 'POST').toUpperCase();

        var payload = {};
        $form.find('[name]').each(function () {
            var name = $(this).attr('name');
            payload[name] = $(this).val();
        });

        // optional: show loader in target
        var loadingTarget = $form.data('loading-target') || '#embed-content-container';

        $.ajax({
            url: url,
            type: ajaxType,
            data: payload,
            dataType: 'json',
            success: function (response) {

                // apply dom_html changes if present
                if (response.dom_html && Array.isArray(response.dom_html)) {
                    response.dom_html.forEach(item => {
                        if (item.action === 'replace') {
                            $(item.selector).html(item.value);
                        } else if (item.action === 'append') {
                            $(item.selector).append(item.value);
                        } else {
                            // fallback: replace
                            $(item.selector).html(item.value);
                        }
                    });
                }

                // show notification if present
                if (res.notification) {
                    if (typeof window.nxShowNotification === "function") {
                        window.nxShowNotification(res.notification);
                    } else {
                        console.warn("nxShowNotification missing");
                        alert(res.notification.value);
                    }
                }


                // run any postrun functions array
                if (response.postrun_functions && Array.isArray(response.postrun_functions)) {
                    response.postrun_functions.forEach(fn => {
                        try {
                            var name = fn.value;
                            if (typeof window[name] === 'function') window[name]();
                        } catch (err) {
                            console.error('postrun function error', err);
                        }
                    });
                }

            },
            error: function (xhr) {
                try {
                    var json = xhr.responseJSON;
                    if (json && json.notification) {
                        if (typeof nxShowNotification !== 'undefined') {
                            nxShowNotification(json.notification);
                        } else {
                            alert(json.notification.value || 'Error occurred');
                        }
                    } else {
                        alert('An error occurred processing your request');
                    }
                } catch (err) {
                    alert('An error occurred');
                }
            }
        });

    });

    $(document).off('click', '.editBillingBtn').on('click', '.editBillingBtn', function () {
        let billingId = $(this).data('billing-id');
        let quotationId = $(this).data('quotation-id');
let source= "q";
        NXOpenCustomModal('billing', source,quotationId, billingId);
    });
     $(document).off('click', '.editBillingBtnsale').on('click', '.editBillingBtnsale', function () {
        let billingId = $(this).data('billing-id');
        let quotationId = $(this).data('quotation-id');
        let source= $(this).data('source');

        NXOpenCustomModal('billing',source, quotationId, billingId);
    });

};



//--------------------------------------custome modal---------------------//

// internal guard to avoid duplicate concurrent requests
window.__NX_customModal = {
    loading: false,
    lastRequestId: 0
};

(function ($) {
    // Helper: generate increasing request id
    function nextRequestId() {
        window.__NX_customModal.lastRequestId = (window.__NX_customModal.lastRequestId || 0) + 1;
        return window.__NX_customModal.lastRequestId;
    }

    // Show / hide modal UI helpers
    function showCustomModal() {
        $('#customModalBackdrop').show();
        $('#customModal').css({ display: 'block', 'pointer-events': 'auto' }).attr('aria-hidden', 'false');
        $('body').addClass('modal-open');
        // bring to top
        $('#customModalBackdrop').css('z-index', 1050);
        $('#customModal').css('z-index', 1060);
    }
    function hideCustomModal() {
        $('#customModal').hide().attr('aria-hidden', 'true').css('pointer-events', 'none');
        $('#customModalBackdrop').hide();
        $('#customModalBody').html('');
        $('#customModalFooter').hide();
        $('body').removeClass('modal-open');
    }

    // Insert loading placeholder (immediate feedback)
    function setModalLoading() {
        $('#customModalBody').html('<div class="p-4 text-center">Loading&hellip;</div>');
        $('#customModalFooter').hide();
        showCustomModal();
    }

    // Open custom modal (debounced/guarded)
    // window.NXOpenCustomModal = function (type, quotation_id, record_id = 0) {
    window.NXOpenCustomModal = function (type, source, quotation_id, record_id = 0) {

        // normalize
        type = String(type || 'products');
        quotation_id = parseInt(quotation_id || 0, 10);

        // if already loading, prevent another immediate call
        if (window.__NX_customModal.loading) {
            // small safeguard: ignore duplicate click (could show a toast if you want)
            return;
        }
        window.__NX_customModal.loading = true;
        var rid = nextRequestId(); // used to ignore stale responses

        // immediate UI
        setModalLoading();

        $.ajax({
            url: '/quo/custom-modal/create',
            data: {
                type: type,
                source: source,
                quotation_id: quotation_id,
                record_id: record_id
            },
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                // ignore if a more recent request is pending/handled
                if (rid !== window.__NX_customModal.lastRequestId) {
                    console.warn('Stale modal response ignored (rid)', rid);
                    return;
                }

                // safety: ensure target exists
                if (!$('#customModalBody').length) {
                    alert('Modal element missing. Include the custom modal partial.');
                    return;
                }

                // Insert dom_html items (robust)
                if (res.dom_html && Array.isArray(res.dom_html)) {
                    res.dom_html.forEach(function (item) {
                        try {
                            if (!item.selector) return;
                            // Prefer direct replace for the target; fallback to html()
                            var $el = $(item.selector);
                            if (!$el.length) {
                                // If selector absent in DOM, skip
                                return;
                            }
                            if (item.action === 'replace') {
                                $el.html(item.value || '');
                            } else if (item.action === 'append') {
                                $el.append(item.value || '');
                            } else {
                                $el.html(item.value || '');
                            }
                        } catch (err) {
                            console.error('apply dom_html error', err, item);
                        }
                    });
                }

                // dom_visibility array handling
                if (res.dom_visibility && Array.isArray(res.dom_visibility)) {
                    res.dom_visibility.forEach(function (d) {
                        try {
                            if (d.selector === '#customModalFooter' && d.action === 'show') {
                                $('#customModalFooter').show();
                            } else if (d.selector) {
                                // other visibility toggles if needed
                                if (d.action === 'show') $(d.selector).show();
                                if (d.action === 'hide') $(d.selector).hide();
                            }
                        } catch (err) { }
                    });
                } else {
                    $('#customModalFooter').show();
                }

                function isValidDateFormat(fmt) {
                    if (!fmt || typeof fmt !== 'string') return false;
                    return /d|m|y/i.test(fmt);
                }

                var fallbackFormat = 'dd-mm-yyyy';
                var fmt = (typeof NX !== 'undefined' && isValidDateFormat(NX.date_picker_format)) ? NX.date_picker_format : fallbackFormat;

                $('.pickadate').each(function () {
                    var $input = $(this);
                    var existing = $input.val();
                    $input.datepicker({
                        format: fmt,
                        language: "en",
                        autoclose: true,
                        todayHighlight: true,
                        clearBtn: true,
                    });

                    if (existing) {
                        $input.datepicker('setDate', existing);
                    }
                });


                $(document).on("change", ".pickadate", function () {
                    let formatted = $(this).datepicker('getDate');

                    if (formatted) {
                        formatted = formatted.toISOString().split('T')[0]; // YYYY-MM-DD
                        $(this).siblings('.mysql-date').val(formatted);
                    }
                });

                showCustomModal();

                if (res.modal_title) {
                    $('#customModalTitle').text(res.modal_title);
                }

                // call any postrun functions that exist
                if (res.postrun_functions && Array.isArray(res.postrun_functions)) {
                    res.postrun_functions.forEach(function (fn) {
                        try {
                            if (fn && fn.value && typeof window[fn.value] === 'function') {
                                window[fn.value]();
                            } else {
                                // log missing initializer but don't fail
                                console.warn('postrun function not found:', fn && fn.value);
                            }
                        } catch (err) {
                            console.error('postrun function error', err);
                        }
                    });
                }
            },
            error: function (xhr) {
                var msg = 'Could not open form';
                try {
                    var j = xhr.responseJSON;
                    if (j && j.notification && j.notification.value) msg = j.notification.value;
                } catch (e) { }
                alert(msg);
            },
            complete: function () {
                // allow next open
                window.__NX_customModal.loading = false;
            }
        });
    };

    //--------------------------test--------------------------------------//

    window.NXLoadQuotationProductsToInvoice = function () {

        if (typeof quotationProducts === 'undefined') return;

        if (typeof NXProductReset === 'function') {
            NXProductReset();
        }

        quotationProducts.forEach(function (p) {
            NXAddProductFromQuotation({
                product_id: p.product_id,
                product_name: p.product_name,
                description: p.product_description,
                uom: p.uom,
                unit_price: p.unit_price,
                qty: p.quantity,
                total: p.total_price
            });
        });
    };

    //-----------------------------------------------------testing-------------------------//

    // Close modal
    window.NXCloseCustomModal = hideCustomModal;

    window.NXValidateModalForm = function (type) {
        let errors = [];

        function req(selector, label) {
            let v = $(selector).val();
            if (!v || v.trim() === "") errors.push(label + " is required");
        }

        // ----------------------------
        // Validation per modal type
        // ----------------------------
        if (type === 'products') {
            if (!$('#products_json').val() || $('#products_json').val() === "[]") {
                errors.push("Please add at least one product.");
            }
        }

        if (type === 'billing') {
            req('#billing_name', "Billing Name");
            req('#billing_email', "Billing Email");
            req('#billing_phone', "Billing Phone");
            req('#billing_address', "Billing Address");
            req('#billing_city', "Billing City");
            req('#billing_state', "Billing State");
            req('#billing_pincode', "Billing Pincode");
            req('#billing_country', "Billing Country");
        }

        if (type === 'shipping') {
            req('#shipping_name', "Shipping Name");
            req('#shipping_address', "Shipping Address");
            req('#shipping_email', "Shipping Email");
            req('#shipping_phone', "Shipping Phone");
            req('#shipping_city', "Shipping City");
            req('#shipping_state', "Shipping State");
            req('#shipping_pincode', "Shipping Pincode");
            req('#shipping_country', "Shipping Country");
        }

        if (type === 'invoice') {
            // req('#invoice_title', "Invoice Title");
            // req('#bill_date', "Invoice Date");
            // req('#bill_due_date', "Invoice Due Date");
            // req('#payment_term', "Invoice Payment Term");
            // req('#bill_status', "Invoice Status");

            // if (!$('#products_json').val() || $('#products_json').val() === '[]') {
            //     errors.push("Please add at least one product");
            // }
        }

        if (type === 'files') {
            let bufferGetter = window.__quo_get_files_buffer || function () { return []; };
            let filesBuffer = bufferGetter();
            if (!filesBuffer.length) {
                errors.push("Please select at least one file.");
            }
        }

        return errors;
    };

    // Submit handler (one place)
    $(document).off('click', '#customModalSubmit').on('click', '#customModalSubmit', function (e) {
        e.preventDefault();

        var type = $('#modal_type').val() || $('#customModalBody').find('#modal_type').val() || 'products';
        var url = '/quo/custom-modal/store';

        let errors = NXValidateModalForm(type);

        if (errors.length > 0) {
            // show error visually
            window.nxShowNotification({
                type: 'error',
                value: errors.join("<br>")
            });
            return; // stop submit
        }

        // For files we must send FormData and include files[] entries
        if (type === 'files') {
            var quotation_id = parseInt($('#quotation_id_modal').val() || $('#customModalBody').find('#quotation_id_modal').val() || 0, 10);
                var source = $('#source').val() || $('#customModalBody').find('#source').val() || 'quotation';
            // fetch selected file objects from modal initializer
            var bufferGetter = window.__quo_get_files_buffer || function () { return []; };
            var filesBuffer = bufferGetter() || [];

            if (!quotation_id) {
                alert('Missing quotation id');
                return;
            }

            if (!filesBuffer.length) {
                if (!confirm('No files selected. Do you want to continue without uploading?')) {
                    return;
                }
            }

            var form = new FormData();
            form.append('_token', $('meta[name="csrf-token"]').attr('content'));
            form.append('type', 'files');
            form.append('quotation_id', quotation_id);
           form.append('source', source); 


            filesBuffer.forEach(function (f, i) {
                form.append('files[]', f, f.name);
            });

            $.ajax({
                url: url,
                method: 'POST',
                data: form,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (res) {
                    if (res.dom_html && Array.isArray(res.dom_html)) {
                        res.dom_html.forEach(function (item) {
                            try {
                                if (!item.selector) return;
                                if (item.action === 'replace') $(item.selector).html(item.value || '');
                                else if (item.action === 'append') $(item.selector).append(item.value || '');
                                else $(item.selector).html(item.value || '');
                            } catch (err) {
                                console.error('apply dom_html error', err, item);
                            }
                        });
                    }

                    if (res.notification) {
                        if (typeof window.nxShowNotification === "function") {
                            window.nxShowNotification(res.notification);
                        } else {
                            window.nxShowNotification(res.notification.value);
                        }
                    }

                    if (res.postrun_functions && Array.isArray(res.postrun_functions)) {
                        res.postrun_functions.forEach(function (fn) {
                            try { if (fn && fn.value && typeof window[fn.value] === 'function') window[fn.value](); } catch (e) { console.error(e); }
                        });
                    }

                    // close modal
                    if (typeof NXCloseCustomModal === 'function') NXCloseCustomModal(); else $('#customModal').hide();
                },
                error: function (xhr) {
                    var msg = 'Error uploading files';
                    try {
                        var j = xhr.responseJSON;
                        if (j && j.notification && j.notification.value) msg = j.notification.value;
                    } catch (e) { }
                    window.nxShowNotification(msg);
                }
            });

            return;
        }

        // non-files types → use previous behavior
        var payload = { type: type, _token: $('meta[name="csrf-token"]').attr('content') };
payload.source = $('#source').val() || $('#customModalBody').find('#source').val() || 'quotation';
        if (type === 'products') {
            payload.quotation_id = parseInt($('#quotation_id_modal').val() || $('#customModalBody').find('#quotation_id_modal').val() || 0, 10);
            payload.products_json = $('#products_json').val() || $('#customModalBody').find('#products_json').val() || '[]';
        } else if (type === 'billing') {
            payload.quotation_id = $('#quotation_id').val() || 0;
            payload.billing_id = $('#billing_id_modal').val() || 0;
            payload.name = $('#billing_name').val();
            payload.email = $('#billing_email').val();
            payload.phone = $('#billing_phone').val();
            payload.address = $('#billing_address').val();
            payload.city = $('#billing_city').val();
            payload.state = $('#billing_state').val();
            payload.pincode = $('#billing_pincode').val();
            payload.country = $('#billing_country').val();
        } else if (type === 'shipping') {
            payload.quotation_id = $('#quotation_id').val() || 0;
            payload.shipping_id = $('#shipping_id_modal').val() || 0;
            payload.name = $('#shipping_name').val();
            payload.email = $('#shipping_email').val();
            payload.phone = $('#shipping_phone').val();
            payload.address = $('#shipping_address').val();
            payload.city = $('#shipping_city').val();
            payload.state = $('#shipping_state').val();
            payload.pincode = $('#shipping_pincode').val();
            payload.country = $('#shipping_country').val();
        } else if (type === 'invoice') {
            payload.invoice_id_modal = $('#invoice_id_modal').val() || 0;
            payload.quotation_id = $('#quotation_id_modal').val();

            // if (!payload.quotation_id_modal || payload.quotation_id_modal == 0) {
            //     nxShowNotification({
            //         type: 'error',
            //         value: 'Quotation ID missing. Please reload the page.'
            //     });
            //     return;
            // }
            // payload.invoice_title = $('#invoice_title').val();
            // payload.invoice_date = $('#bill_date').val();
            // payload.invoice_due_date = $('#bill_due_date').val();
            // payload.bill_status = $('#bill_status').val();
            // payload.payment_term = $('#payment_term').val();
            payload.bill_terms=$('#terms').val();
            payload.invoice_date=$('#invoice_date').val();
            payload.bill_due_date=$('#bill_due_date_add_edit').val();
            payload.saleorder_id=$('#saleorder_id').val();


            payload.products_json = $('#products_json_i').val();

            payload.subtotal = $('#invoice_subtotal').val();
            payload.gst_amount = $('#invoice_gst_amount').val();
            payload.total_amount = $('#invoice_amount').val();
       } else if (type === 'receivable') {
            payload.invoice_id     = $('#invoice_id_modal').val() || 0;
            payload.quotation_id         = $('#quotation_id_modal').val() || 0;

            // Hidden totals
            payload.subtotal             = $('#invoice_subtotal').val();
            payload.gst_amount            = $('#invoice_gst_amount').val();
            payload.payable_total_amount  = $('#invoice_amount').val();

            // Main fields
            payload.amount                = $('#receivable_amount').val();
            payload.remaining_amount      = $('#receivable_remaining_amount').val();
            payload.due_date              = $('#receivable_due_date').val();
            payload.payment_type          = $('#receivable_payment_type').val();
            payload.payment_date          = $('#receivable_payment_date').val();
            payload.is_gst_inclusive      = $('input[name="is_gst_inclusive"]').val();
            payload.payable_gst           = $('input[name="payable_gst"]').val();

            // Items
            payload.items = [];
            $('input[name="item_id[]"]').each(function(i){
                payload.items.push({
                    item_id      : $(this).val(),
                    product_name : $('input[name="product_name[]"]').eq(i).val(),
                    quantity     : $('input[name="quantity[]"]').eq(i).val(),
                    uom          : $('input[name="uom[]"]').eq(i).val(),
                    unit_price   : $('input[name="unit_price[]"]').eq(i).val(),
                    row_total    : $('input[name="row_total[]"]').eq(i).val(),
                });
            });
        }



        $.ajax({
            url: url,
            method: 'POST',
            data: payload,
            dataType: 'json',
            success: function (res) {
                // replace DOM areas if provided
                if (res.dom_html && Array.isArray(res.dom_html)) {
                    res.dom_html.forEach(function (item) {
                        try {
                            if (!item.selector) return;
                            if (item.action === 'replace') $(item.selector).html(item.value || '');
                            else if (item.action === 'append') $(item.selector).append(item.value || '');
                            else $(item.selector).html(item.value || '');
                        } catch (err) {
                            console.error('apply dom_html error', err, item);
                        }
                    });
                }

                // show notification
                if (res.notification) {
                    if (typeof window.nxShowNotification === "function") {
                        window.nxShowNotification(res.notification);
                    } else {
                        window.nxShowNotification(res.notification.value);
                    }
                }

                // run postrun functions
                if (res.postrun_functions && Array.isArray(res.postrun_functions)) {
                    res.postrun_functions.forEach(function (fn) {
                        try { if (fn && fn.value && typeof window[fn.value] === 'function') window[fn.value](); } catch (e) { console.error(e); }
                    });
                }

                // close modal
                if (typeof NXCloseCustomModal === 'function') NXCloseCustomModal(); else $('#customModal').hide();
            },
            error: function (xhr) {
                var msg = 'Error saving';
                try {
                    var j = xhr.responseJSON;
                    if (j && j.notification && j.notification.value) msg = j.notification.value;
                } catch (e) { }
                window.nxShowNotification(msg);
            }
        });
    });


    // Wire close buttons (unify)
    $(document).off('click', '#customModalClose, #customModalCloseBtn, #customModalBackdrop').on('click', '#customModalClose, #customModalCloseBtn, #customModalBackdrop', function (e) {
        e.preventDefault();
        hideCustomModal();
    });

    // global add button click binding (ensure single binding)
    // $(document).off('click', '#globalAddButton').on('click', '#globalAddButton', function (e) {
    //     e.preventDefault();
    //     // Guard: if button has NX class that could trigger other handlers, stop propagation
    //     e.stopImmediatePropagation();

    //     var $btn = $(this);
    //     var type = $btn.attr('data-modal-type') || $btn.data('modal-type') || 'products';
    //     var qid = $btn.attr('data-quotation-id') || $btn.data('quotation-id') || 0;
    //      var qid = qid + (source === 'sales' ? 'S' : 'Q');

    //     NXOpenCustomModal(type, qid);
    // });
$(document).off('click', '#globalAddButton').on('click', '#globalAddButton', function (e) {
    e.preventDefault();
    e.stopImmediatePropagation();

    var $btn = $(this);

    var type = $btn.data('modal-type') || 'products';
    var source = $btn.data('source') || 'quotation';     
    var qid = $btn.data('quotation-id') || 0;

    NXOpenCustomModal(type, source, qid, 0); 
});


    $(document).off('click', '#billingAddBtn').on('click', '#billingAddBtn', function () {
        let quotationId = $(this).data('quotation-id');
        NXOpenCustomModal('billing', quotationId, 0);   // ADD MODE
    });

    $(document).off('click', '.editBillingBtn').on('click', '.editBillingBtn', function () {
        let billingId = $(this).data('billing-id');
        let quotationId = $(this).data('quotation-id');

        NXOpenCustomModal('billing', quotationId, billingId);  // EDIT MODE
    });

    // ADD shipping
    $(document).on("click", "#shippingAddBtn", function () {
        let qid = $(this).data("quotation-id");
        NXOpenCustomModal('shipping', qid, 0);
    });

    // EDIT shipping
    $(document).on("click", ".shippingEditBtn", function () {
        let sid = $(this).data("shipping-id");
        let qid = $(this).data("quotation-id");
        let source = "q";

        NXOpenCustomModal('shipping',source, qid, sid);
    });
  $(document).on("click", ".shippingEditBtnsale", function () {
        let sid = $(this).data("shipping-id");
        let qid = $(this).data("quotation-id");
        let source = $(this).data("source");


        NXOpenCustomModal('shipping', source,qid, sid);
    });
    // ADD invoice
    $(document).on("click", "#invoiceAddBtn", function () {
        let qid = $(this).data("quotation-id");
        NXOpenCustomModal('invoice', qid, 0);
    });

    // EDIT invoice
    $(document).on("click", ".invoiceEditBtn", function () {
        let sid = $(this).data("invoice-id");
        let qid = $(this).data("quotation-id");

        NXOpenCustomModal('invoice', qid, sid);
    });

    $(document).on("click", "#filesAddBtn", function () {
        let qid = $(this).data("quotation-id");
        NXOpenCustomModal("files", qid, 0);
    });

    const ALLOWED_TABS = ['products', 'billing', 'shipping', 'invoice', 'files'];

    function detectActiveTabKey() {
        // 1) First try active nav-link (most accurate)
        let $active = $('.profile-tab .nav-link.active');

        if ($active.length) {
            let key = $active.data('tab-key');
            if (key) return key;
        }

        // 2) If NX AJAX loads tab content, use last-url
        let url = $('#embed-content-container').data('last-url') || '';

        if (url.includes('/products')) return 'products';
        if (url.includes('/billing')) return 'billing';
        if (url.includes('/shipping')) return 'shipping';
        if (url.includes('/invoice')) return 'invoice';
        if (url.includes('/files')) return 'files';
        if (url.includes('/projects')) return 'projects';


        return 'overview';
    }
function updateProjectAddButton() {
    let key = detectActiveTabKey();
    let $projectBtn = $('.add-edit-project-button-sale');

    if (key === 'projects') {
        $projectBtn.show();
    } else {
        $projectBtn.hide();
    }
}

    function updateGlobalAddButton() {
        let key = detectActiveTabKey();
        let $btn = $('#globalAddButton');

        // Show only for allowed tabs
        if (ALLOWED_TABS.includes(key)) {
            $btn.show();
            $btn.attr('data-modal-type', key);
        } else {
            $btn.hide();
        }

        // ensure quotation id remains
        let qid =
            $btn.attr('data-quotation-id') ||
            $('meta[name="quotation-id"]').attr('content') ||
            0;

        $btn.attr('data-quotation-id', qid);
    }

    // $(document).ready(updateGlobalAddButton);
    $(document).ready(function () {
    updateGlobalAddButton();
    updateProjectAddButton();
});


    // After AJAX tab loads
    $(document).ajaxComplete(function (e, xhr, settings) {
        $('#embed-content-container').data('last-url', settings.url || '');
        updateGlobalAddButton();
         updateProjectAddButton();
    });

    // On tab click
    // $(document).on('click', '.profile-tab .nav-link', function () {
    //     setTimeout(updateGlobalAddButton, 80);
    // });
$(document).on('click', '.profile-tab .nav-link', function () {
    setTimeout(function () {
        updateGlobalAddButton();
        updateProjectAddButton();
    }, 80);
});

})(jQuery);

window.nxShowNotification = function (options) {
    if (!options) return;

    let type = options.type || 'info';
    let message = options.value || options.message || 'Done';

    let container = document.getElementById('novaToastContainer');
    if (!container) return;

    let toast = document.createElement('div');
    toast.className = `nova-toast nova-toast-${type}`;
    toast.innerText = message;

    container.appendChild(toast);

    // Remove after animation completes (4 sec total)
    setTimeout(() => {
        toast.remove();
    }, 4200);
};
$(document).ready(function () {

    // Sale Order Searchable Select2
    $('#saleorder_id_select').select2({
        placeholder: "Search Sale Orders",
        width: '100%',
    });

    // When Sale Order Selected
    $('#saleorder_id_select').on('select2:select', function (e) {
        let data = e.params.data;
        let client_id = data.client_id;

        if (client_id) {
            let clientSelect = $('#project_clientid');

            $.ajax({
                url: '/feed/company_names',
                data: { id: client_id },
                success: function (res) {
                    let client = res.results[0];

                    let newOption = new Option(client.text, client.id, true, true);
                    clientSelect.append(newOption).trigger('change');
                }
            });
        }
    });

});

window.NXInvoiceManage = function () {

    $(document).off("click", "#invoiceAddBtn").on("click", "#invoiceAddBtn", function () {
        NXOpenCustomModal("invoice", $(this).data("quotation-id"));
    });

    $(document).off("click", ".invoiceEditBtn").on("click", ".invoiceEditBtn", function () {
        NXOpenCustomModal("invoice", $(this).data("quotation-id"), $(this).data("invoice-id"));
    });

    $(document).off("click", ".invoiceDeleteBtn").on("click", ".invoiceDeleteBtn", function () {

        let id = $(this).data("id");
        let qid = $(this).data("quotation-id");

        if (!confirm("Are you sure you want to delete this invoice?")) return;

        $.post('/quo/invoice/delete', {
            _token: $('meta[name="csrf-token"]').attr('content'),
            id: id,
            quotation_id: qid
        }, function (res) {

            if (res.dom_html && Array.isArray(res.dom_html)) {
                res.dom_html.forEach(function (item) {
                    if (!item.selector) return;
                    if (item.action === 'replace') $(item.selector).html(item.value || '');
                });
            }

            if (res.notification && typeof window.nxShowNotification === 'function') {
                window.nxShowNotification(res.notification);
            }

            if (res.postrun_functions) {
                res.postrun_functions.forEach(function (fn) {
                    if (fn.value && typeof window[fn.value] === 'function') {
                        window[fn.value]();
                    }
                });
            }

        }).fail(function (xhr) {
            alert("Error deleting invoice.");
        });
    });

    $(document).on('change', '#gst_checkbox', function () {
        updateInvoiceTotals();
    });

    updateInvoiceTotals();

    $(document).on('input', '#gst_percent', function () {
        updateInvoiceTotals();
    });

};

window.NXInvoiceManage = function () {
    $(document).off("click", "#filesAddBtn").on("click", "#filesAddBtn", function () {
        let qid = $(this).data("quotation-id");
        NXOpenCustomModal("files", qid, 0);
    });
}

// call to load preview into embed container
$(document).on('click', '#quoPdfPreviewBtn', function (e) {
    e.preventDefault();
    var qid = $(this).data('quotation-id') || $('meta[name="quotation-id"]').attr('content') || "{{ $quotation->quotation_id ?? '' }}";

    $.ajax({
        url: '/quo/' + qid + '/pdf/preview',
        method: 'GET',
        dataType: 'json',
        success: function (res) {
            if (res.dom_html && Array.isArray(res.dom_html)) {
                res.dom_html.forEach(function (item) {
                    if (item.selector) {
                        $(item.selector).html(item.value);
                    }
                });
            } else {
                console.warn('Unexpected response from pdf preview');
            }
            // after preview loads, update Download button href (in case qid changed)
            $('#quoPdfDownloadBtn').attr('href', '/quo/' + qid + '/pdf/download');
        },
        error: function (xhr) {
            var msg = 'Could not load PDF preview';
            try { var j = xhr.responseJSON; if (j && j.notification) msg = j.notification.value; } catch (e) { }
            alert(msg);
        }
    });
});

$(document).on('click', '#salePdfPreviewBtn', function (e) {
    e.preventDefault();
    var qid = $(this).data('quotation-id') || $('meta[name="quotation-id"]').attr('content') || "{{ $quotation->quotation_id ?? '' }}";

    $.ajax({
        url: '/sale-order/' + qid + '/pdf/preview',
        method: 'GET',
        dataType: 'json',
        success: function (res) {
            if (res.dom_html && Array.isArray(res.dom_html)) {
                res.dom_html.forEach(function (item) {
                    if (item.selector) {
                        $(item.selector).html(item.value);
                    }
                });
            } else {
                console.warn('Unexpected response from pdf preview');
            }
            // after preview loads, update Download button href (in case qid changed)
            $('#salePdfDownloadBtn').attr('href', '/sale-order/' + qid + '/pdf/download');
        },
        error: function (xhr) {
            var msg = 'Could not load PDF preview';
            try { var j = xhr.responseJSON; if (j && j.notification) msg = j.notification.value; } catch (e) { }
            alert(msg);
        }
    });
});
$(document).on("change", "#copyBillingToShipping", function () {
    let opt = $(this).find(":selected");
    if (!opt.val()) return; // do nothing for empty

    $("#shipping_name").val(opt.data("name"));
    $("#shipping_email").val(opt.data("email"));
    $("#shipping_phone").val(opt.data("phone"));
    $("#shipping_address").val(opt.data("address"));
    $("#shipping_city").val(opt.data("city"));
    $("#shipping_state").val(opt.data("state"));
    $("#shipping_pincode").val(opt.data("pincode"));
    $("#shipping_country").val(opt.data("country"));
});


window.ReloadProductsTab = function () {
    let quotationId = $('#globalAddButton').data('quotation-id');

    $.ajax({
        url: '/quo/products',
        method: 'GET',
        data: { quotation_id: quotationId },
        success: function (res) {

            if (res.dom_html) {
                res.dom_html.forEach(item => {
                    $(item.selector).html(item.value);
                });
            }

            if (res.postrun_functions) {
                res.postrun_functions.forEach(fn => {
                    let f = fn.value;
                    if (typeof window[f] === 'function') window[f]();
                });
            }
        }
    });
};

window.ReloadBillingTab = function () {
    let quotationId = $('#globalAddButton').data('quotation-id');

    $.ajax({
        url: '/quo/billing',
        method: 'GET',
        xhrFields: { withCredentials: true }, // <— VERY IMPORTANT
        data: { quotation_id: quotationId },
        success: function (res) {
            if (res.dom_html) {
                res.dom_html.forEach(item => {
                    $(item.selector).html(item.value);
                });
            }

            // run postrun functions if exist
            if (res.postrun_functions) {
                res.postrun_functions.forEach(fn => {
                    let f = fn.value;
                    if (typeof window[f] === 'function') window[f]();
                });
            }
        }
    });
};

window.ReloadShippingTab = function () {
    let quotationId = $('#globalAddButton').data('quotation-id');

    $.ajax({
        url: '/quo/shipping',
        method: 'GET',
        xhrFields: { withCredentials: true }, // <— VERY IMPORTANT
        data: { quotation_id: quotationId },
        success: function (res) {
            if (res.dom_html) {
                res.dom_html.forEach(item => {
                    $(item.selector).html(item.value);
                });
            }

            // run postrun functions if exist
            if (res.postrun_functions) {
                res.postrun_functions.forEach(fn => {
                    let f = fn.value;
                    if (typeof window[f] === 'function') window[f]();
                });
            }
        }
    });
};

window.ReloadInvoiceTab = function () {
    let quotationId = $('#globalAddButton').data('quotation-id');

    $.ajax({
        url: '/quo/invoice',
        method: 'GET',
        xhrFields: { withCredentials: true }, // <— VERY IMPORTANT
        data: { quotation_id: quotationId },
        success: function (res) {
            if (res.dom_html) {
                res.dom_html.forEach(item => {
                    $(item.selector).html(item.value);
                });
            }

            // run postrun functions if exist
            if (res.postrun_functions) {
                res.postrun_functions.forEach(fn => {
                    let f = fn.value;
                    if (typeof window[f] === 'function') window[f]();
                });
            }
        }
    });
};

window.ReloadFilesTab = function () {
    let quotationId = $('#globalAddButton').data('quotation-id') || $('meta[name="quotation-id"]').attr('content') || 0;
    $.ajax({
        url: '/quo/files',
        method: 'GET',
        data: { quotation_id: quotationId },
        success: function (res) {
            if (res.dom_html) {
                res.dom_html.forEach(item => {
                    $(item.selector).html(item.value);
                });
            }
            if (res.postrun_functions) {
                res.postrun_functions.forEach(fn => {
                    if (typeof window[fn.value] === 'function') window[fn.value]();
                });
            }
        }
    });
};

let originalQty = {};
let originalTotal = {};

// $(document).on("click", ".productEditBtn", function () {

//     let row = $(this).closest("tr");
//     let id = row.attr('id').replace("item_", "");

//     let qty = row.find("td:eq(1)").text().trim();
//     let rate = row.find("td:eq(2)").text().replace("₹", "").trim();
//     let total = row.find("td:eq(3)").text().replace("₹", "").trim();

//     // Backup original HTML
//     row.data("original-html", row.html());

//     // Apply edit UI
//     row.html(`
//         <td>${row.find("td:eq(0)").text()}</td>

//         <td>
//             <input type="number" class="form-control form-control-sm editQty" value="${qty}">
//         </td>

//         <td>₹${rate}</td>

//         <td>
//             <input type="text" class="form-control form-control-sm editTotal" value="${total}" readonly>
//         </td>

//         <td class="inline-edit-actions">
//             <button class="btn bg-transparent btn-sm productSaveBtn" data-id="${id}">✓</button>
//             <button class="btn bg-transparent btn-sm productCancelBtn">✕</button>
//         </td>
//     `);

//     // Force immediate UI repaint so buttons appear instantly
//     row.hide().show(0);
// });
// ------- Auto-update total on quantity change -------
// $(document).on("input", ".editQty", function () {
//     let row = $(this).closest("tr");
//     let qty = parseFloat($(this).val()) || 0;
//     let rate = parseFloat(row.find("td:eq(2)").text().replace("₹", "")) || 0;

//     row.find(".editTotal").val((qty * rate).toFixed(2));
// });


// // ------- Cancel Inline Edit -------
// $(document).on("click", ".productCancelBtn", function () {
//     let row = $(this).closest("tr");
//     row.html(row.data("original-html"));
// });

$(document).on("click", ".productEditBtn", function () {
    let row = $(this).closest("tr");
    let id = row.attr('id').replace("item_", "");

    // Get the product name, UOM, and other data
    let productName = row.find("td:eq(0)").text().trim(); // Product name
    let uom = row.find("td:eq(1)").text().trim(); // UOM
    let qty = row.find("td:eq(2)").text().trim(); // Quantity (from the table)
    let rate = row.find("td:eq(3)").text().replace("₹", "").trim(); // Rate (Price), removing ₹
    let total = row.find("td:eq(4)").text().replace("₹", "").trim(); // Total, removing ₹

    // Backup the original HTML so we can restore it if the user cancels
    row.data("original-html", row.html());

    // Apply the editable UI to the row
    row.html(`
        <td>${productName}</td>
        <!-- UOM field -->
        <td>
            <input type="text" class="form-control form-control-sm editUOM" value="${uom}">
        </td>
        <!-- Qty field -->
        <td>
            <input type="number" class="form-control form-control-sm editQty" value="${qty}">
        </td>
        <!-- Rate field (Price) -->
        <td>
            <input type="number" class="form-control form-control-sm editRate" value="${rate}">
        </td>
        <!-- Total field (readonly) -->
        <td>
            <input type="text" class="form-control form-control-sm editTotal" value="${total}" readonly>
        </td>
        <td class="inline-edit-actions">
            <button class="btn bg-transparent btn-sm productSaveBtn" data-id="${id}">✓</button>
            <button class="btn bg-transparent btn-sm productCancelBtn">✕</button>
        </td>
    `);

    // Force immediate UI repaint so buttons appear instantly
    row.hide().show(0);
});

// ------- Auto-update total on quantity change -------
$(document).on("input", ".editQty", function () {
    let row = $(this).closest("tr");
    let qty = parseFloat($(this).val()) || 0; // Get the updated quantity
    let rate = parseFloat(row.find(".editRate").val()) || 0; // Get the updated rate from the editable field

    // Calculate and update the total
    row.find(".editTotal").val((qty * rate).toFixed(2));
});

// ------- Cancel Inline Edit -------
$(document).on("click", ".productCancelBtn", function () {
    let row = $(this).closest("tr");
    row.html(row.data("original-html"));
});





// ------- Save Inline Edit (AJAX) -------
// $(document).on("click", ".productSaveBtn", function () {

//     let id = $(this).data("id");
//     let row = $(this).closest("tr");

//     let qty = parseFloat(row.find(".editQty").val()) || 0;
//     let total = parseFloat(row.find(".editTotal").val()) || 0;

//     $.ajax({
//         url: "/quo/products/update", // create this route
//         method: "POST",
//         data: {
//             id: id,
//             quantity: qty,
//             total_price: total,
//             _token: $('meta[name="csrf-token"]').attr("content")
//         },
//         success: function (res) {

//             // Re-render the products table
//             if (res.dom_html) {
//                 res.dom_html.forEach(item => {
//                     $(item.selector).html(item.value);
//                 });
//             }

//             // Show toast
//             if (res.notification) {
//                 nxShowNotification(res.notification);
//             }

//             // **Restore the row HTML**
//             row.html(`
//                 <td>${row.find("td:eq(0)").text()}</td>
//                 <td>${qty}</td>
//                 <td>${row.find("td:eq(2)").text()}</td>
//                 <td>₹${total.toFixed(2)}</td>
//                 <td>
//                     <span class="list-table-action dropdown font-size-inherit">
//                         <button type="button" title="edit"
//                                                     class="data-toggle-action-tooltip btn btn-outline-info btn-sm productEditBtn"
//                                                     data-id="{{ $item->id }}">
//                                                     <i class="ti-new-window"></i>
//                                                 </button>
//                         <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
//                                                 class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm productDeleteBtn"
//                                                 data-id="{{ $item->id }}">
//                                                 <i class="sl-icon-trash"></i>
//                                             </button>
//                     </span>
//                 </td>
//             `);

//             // **Reload table completely**
//             if (typeof ReloadProductsTab === "function") {
//                 ReloadProductsTab();
//             }

//             // Run any init functions
//             if (res.postrun_functions) {
//                 res.postrun_functions.forEach(fn => {
//                     if (typeof window[fn.value] === "function") window[fn.value]();
//                 });
//             }
//         }
//     });
// });
// ------- Save Inline Edit (AJAX) -------
$(document).on("click", ".productSaveBtn", function () {

    let id = $(this).data("id");
    let row = $(this).closest("tr");

    // Get updated values for quantity, rate, total, and UOM
    let qty = parseFloat(row.find(".editQty").val()) || 0;
    let rate = parseFloat(row.find(".editRate").val()) || 0;  // Get rate (price)
    // let total = parseFloat(row.find(".editTotal").val()) || 0;
     let total = (qty * rate).toFixed(2);
    let uom = row.find(".editUOM").val().trim();  // Get UOM (unit of measure)

    // Send the data to the server via AJAX
    $.ajax({
        // url: "/quo/products/update", // Make sure this route is correctly defined we were usiing this in quo
        url: "/sale-order/products/update",
        method: "POST",
        data: {
            id: id,
            quantity: qty,
            rate: rate,  // Send the updated rate to the server
            total_price: total,
            uom: uom, // Send the updated UOM to the server
            _token: $('meta[name="csrf-token"]').attr("content")
        },
        success: function (res) {

            // Re-render the products table if needed
            if (res.dom_html) {
                res.dom_html.forEach(item => {
                    $(item.selector).html(item.value);
                });
            }

            // Show toast notification if any
            if (res.notification) {
                nxShowNotification(res.notification);
            }

            // **Restore the row HTML after saving**
            row.html(`
                <td>${row.find("td:eq(0)").text()}</td>  <!-- Product Name -->
                <td>${uom}</td>  <!-- Updated UOM -->
                <td>${qty}</td>  <!-- Updated Quantity -->
                <td>₹${rate.toFixed(2)}</td>  <!-- Updated Rate -->
                <td>₹${total.toFixed(2)}</td>  <!-- Updated Total -->
                <td>
                    <span class="list-table-action dropdown font-size-inherit">
                        <button type="button" title="edit"
                                class="data-toggle-action-tooltip btn btn-outline-info btn-sm productEditBtn"
                                data-id="${id}">
                            <i class="ti-new-window"></i>
                        </button>
                        <button type="button" title="{{ cleanLang(__('lang.delete')) }}"
                                class="data-toggle-action-tooltip btn btn-outline-danger btn-circle btn-sm productDeleteBtn"
                                data-id="${id}">
                            <i class="sl-icon-trash"></i>
                        </button>
                    </span>
                </td>
            `);

            // **Reload table completely** if necessary
            if (typeof ReloadProductsTab === "function") {
                ReloadProductsTab();
            }

            // Run any post-save functions
            if (res.postrun_functions) {
                res.postrun_functions.forEach(fn => {
                    if (typeof window[fn.value] === "function") window[fn.value]();
                });
            }
        }
    });
});


//----------------------delete modal for billing/shipping/products/invoice/files-----------------------------//

let deleteType = null;       // product | billing | shipping / invoice
let deleteId = null;         // id for whichever item

$(document).on("click", ".productDeleteBtn", function () {
    deleteType = "product";
    deleteId = $(this).data("id");

    $("#deleteModalTitle").text("Delete Product");
    $("#deleteModalMessage").text("Are you sure you want to delete this product?");

    $("#deleteBillingModal").show();
});

$(document).on("click", ".saleProductDeleteBtn", function () {
    deleteType = "sale_product";   // NEW TYPE
    deleteId = $(this).data("id");

    $("#deleteModalTitle").text("Delete Sales Product");
    $("#deleteModalMessage").text("Are you sure you want to delete this product from this sale?");
    $("#deleteBillingModal").show();
});


$(document).on("click", ".billingDeleteBtn", function () {
    deleteType = "billing";
    deleteId = $(this).data("id");

    $("#deleteModalTitle").text("Delete Billing Address");
    $("#deleteModalMessage").text("Are you sure you want to delete this billing address?");

    $("#deleteBillingModal").show();
});
$(document).on("click", ".billingDeleteBtnsale", function () {
    deleteType = "billing_sale";
    deleteId = $(this).data("id");
    // source = "sales";

    $("#deleteModalTitle").text("Delete Billing Address");
    $("#deleteModalMessage").text("Are you sure you want to delete this billing address?");

    $("#deleteBillingModal").show();
});
$(document).on("click", ".shippingDeleteBtn", function () {
    deleteType = "shipping";
    deleteId = $(this).data("id");

    $("#deleteModalTitle").text("Delete Shipping Address");
    $("#deleteModalMessage").text("Are you sure you want to delete this shipping address?");

    $("#deleteBillingModal").show();
});
$(document).on("click", ".shippingDeleteBtnsale", function () {
    deleteType = "shipping_sale";
    deleteId = $(this).data("id");
    // source = "sales";

    $("#deleteModalTitle").text("Delete Shipping Address");
    $("#deleteModalMessage").text("Are you sure you want to delete this shipping address?");

    $("#deleteBillingModal").show();
});
$(document).on("click", ".invoiceDeleteBtn", function () {
    deleteType = "invoice";
    deleteId = $(this).data("id");

    $("#deleteModalTitle").text("Delete invoice");
    $("#deleteModalMessage").text("Are you sure you want to delete this invoice?");

    $("#deleteBillingModal").show();
});

$(document).on("click", ".fileDeleteBtn", function () {
    deleteType = "files";
    deleteId = $(this).data("id");

    $("#deleteModalTitle").text("Delete file");
    $("#deleteModalMessage").text("Are you sure you want to delete this file?");

    $("#deleteBillingModal").show();
});

$("#deleteBillingClose, #deleteBillingCancel").on("click", function () {
    $("#deleteBillingModal").hide();
    deleteType = null;
    deleteId = null;
});
$(document).on("click", ".timeSheetDeleteBtn", function () {

    deleteType = "timesheet"; // identify what we are deleting
    deleteId = $(this).data("id");

    $("#deleteModalTitle").text("Delete Time Sheet Entry");
    $("#deleteModalMessage").text("Are you sure you want to delete this time sheet entry?");

    $("#deleteBillingModal").show(); // reuse same modal
});
$(document).on("click", ".projectinv", function () {

    deleteType = "projectinv"; // identify what we are deleting
    deleteId = $(this).data("id");

    $("#deleteModalTitle").text("Delete  Entry");
    $("#deleteModalMessage").text("Are you sure you want to delete this  entry?");

    $("#deleteBillingModal").show(); // reuse same modal
});
$("#deleteBillingConfirm").on("click", function () {

    if (!deleteType || !deleteId) return;

    let url = "";
    let payload = {
        _token: $('meta[name="csrf-token"]').attr("content")
    };

    // --- ROUTING LOGIC ---
    if (deleteType === "product") {
        url = "/quo/products/delete";
        payload.id = deleteId;
    }
    else if (deleteType === "sale_product") {
    url = "/sales/products/delete";
    payload.id = deleteId;
    }
    else if (deleteType === "shipping_sale") {
    url = "/sale-order/shipping/delete";
    payload.id = deleteId;
    }
    else if (deleteType === "billing_sale") {
    url = "/sale-order/billing/delete";
    payload.id = deleteId;
    }
    else if (deleteType === "billing") {
        url = "/quo/billing/delete";
        payload.billing_id = deleteId;
    }
    else if (deleteType === "shipping") {
        url = "/quo/shipping/delete";
        payload.shipping_id = deleteId;
    }
    else if (deleteType === "invoice") {
        url = "/quo/invoice/delete";
        payload.id = deleteId;
        payload.quotation_id = $(this).data("quotation-id")
            || $('.invoiceDeleteBtn[data-id="' + deleteId + '"]').data("quotation-id");
    }
    else if (deleteType === "files") {
        url = "/quo/files/delete";
        payload.files_id = deleteId;
    }else if (deleteType === "timesheet") {
    url = "/timecard/delete";
    payload.id = deleteId;
}else if (deleteType === "projectinv") {
    url = "/pi/delete";
    payload.id = deleteId;
}


    // --- AJAX CALL ---
    $.ajax({
        url: url,
        method: "POST",
        data: payload,
        success: function (res) {

            nxShowNotification(res.notification);

            $("#deleteBillingModal").hide();
            let tempType = deleteType; // backup
            deleteType = null;
            deleteId = null;

            // --- Reload corresponding tab ---
            if (tempType === "product" && typeof ReloadProductsTab === "function") {
                ReloadProductsTab();
            }
            if (tempType === "billing" && typeof ReloadBillingTab === "function") {
                ReloadBillingTab();
            }
            if (tempType === "shipping" && typeof ReloadShippingTab === "function") {
                ReloadShippingTab();
            }
            if (tempType === "invoice" && typeof ReloadInvoiceTab === "function") {
                ReloadInvoiceTab();
            }
            if (tempType === "files" && typeof ReloadInvoiceTab === "function") {
                ReloadFilesTab();
            }
        },
        error: function () {
            nxShowNotification({ type: "error", value: "Delete failed" });
        }
    });
});

//-------------------------------------custome modal--------------------------//
//-----------------------------------------Testing-------------------------------//
//====================================Quotation JS Ends========================================//

//====================================Saleorder JS Starts========================================//

//====================================Saleorder JS Ends========================================//

/**----------------pratap function ends----------------*/

/**--------------------------------------------------------------------------------------
 * [LEADS - CONVERT] 
 * @description: validation for converting a lead
 * -------------------------------------------------------------------------------------*/
function NXLeadConvert() {
    $("#convertLeadForm").validate({
        rules: {
            first_name: 'required',
            last_name: 'required',
            client_company_name: 'required',
            email: 'required'
        },
        submitHandler: function (form) {
            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#createCustomerButton"));
        }
    });
}

/**--------------------------------------------------------------------------------------
 * [LEADS - CREATE] 
 * @description: validation for creating a lead
 * -------------------------------------------------------------------------------------*/
function NXLeadCreate() {

    //clean up lead value field - strip symbols and none numric
    $(document).on('click', '#commonModalSubmitButton', function () {
        if ($('#lead_value').length) {
            var lead_value = $("#lead_value").val();
            $("#lead_value").val(lead_value.replace(/[^0-9.]/g, ""));
        }
    });

    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            lead_title: "required",
            lead_firstname: "required",
            lead_lastname: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [LEADS - KANBAN] 
 * @description: bootstrap the kanban board
 * -------------------------------------------------------------------------------------*/
function NXLeadsKanban() {

    if ($(".js-trigger-leads-kanban-board").length) {

        //variable
        var lead_position = $("#leads-view-wrapper").attr('data-position');

        //dga and drop
        var cardsDraggable = dragula({
            isContainer: function (el) {
                return el.classList.contains('kanban-content');
            }
        }).on('drag', function (card) {
            // add 'is-moving' class to element being dragged
            card.classList.add('is-moving');
        })
            .on('dragend', function (card) {
                // remove 'is-moving' class from element after dragging has stopped
                card.classList.remove('is-moving');
                // add the 'is-moved' class for 600ms then remove it
                window.setTimeout(function () {
                    card.classList.add('is-moved');
                    window.setTimeout(function () {
                        card.classList.remove('is-moved');
                    }, 600);
                }, 100);

                //this card id
                var this_lead_id = $(card).attr('data-lead-id');

                //previous card's lead  id
                var previous_list = $(card).prevAll()
                var previous_lead_id = '';
                previous_list.each(function () {
                    if ($(this).hasClass('kanban-card')) {
                        previous_lead_id = $(this).attr('data-lead-id');
                        return false;
                    }
                });

                //next card's lead id
                var next_lead_id = $(card).next('.kanban-card').attr('data-lead-id');
                if (typeof next_lead_id == 'undefined') {
                    next_lead_id = '';
                }

                //board
                var board_name = $(card).parent('.kanban-content').attr('data-board-name');

                //ajax update request
                var update_position = $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'post',
                    url: lead_position,
                    dataType: 'json',
                    data: 'lead_id=' + this_lead_id + '&previous_lead_id=' + previous_lead_id +
                        '&next_lead_id=' + next_lead_id + '&status=' + board_name,
                });
            });
    }
}
if ($(".js-trigger-leads-kanban-board").length) {
    NXLeadsKanban();
}


/**--------------------------------------------------------------------------------------
 * [LEADS - CREATE] 
 * @description: validation for creating a lead
 * -------------------------------------------------------------------------------------*/
function NXTaskCreate() {
initParaDynamicSystem();
    //task type selector
    $(".task_type_selector").on('click', function () {
        $("#task_type").val($(this).val());
    });

    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            task_title: "required",
            task_projectid: "required",
            task_priority: "required",
        },
        submitHandler: function (form) {
            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });

    
}
function NXSubtasksCreate() {

    //task type selector
    $(".task_type_selector").on('click', function () {
        $("#task_type").val($(this).val());
    });

    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            task_title: "required",
            task_projectid: "required",
            task_priority: "required",
        },
        submitHandler: function (form) {
            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [LEADS - KANBAN] 
 * @description: bootstrap the kanban board
 * -------------------------------------------------------------------------------------*/
function NXTasksKanban() {

    if ($("#js-tasks-kanban-wrapper").length) {

        //position
        var task_position = $("#js-tasks-kanban-wrapper").attr('data-position');

        //gragable
        var cardsDraggable = dragula({
            isContainer: function (el) {
                return el.classList.contains('kanban-content');
            }
        }).on('drag', function (card) {
            // add 'is-moving' class to element being dragged
            card.classList.add('is-moving');
        })
            .on('dragend', function (card) {
                // remove 'is-moving' class from element after dragging has stopped
                card.classList.remove('is-moving');
                // add the 'is-moved' class for 600ms then remove it
                window.setTimeout(function () {
                    card.classList.add('is-moved');
                    window.setTimeout(function () {
                        card.classList.remove('is-moved');
                    }, 600);
                }, 100);

                //this card id
                var this_task_id = $(card).attr('data-task-id');

                //previous card's task  id
                var previous_list = $(card).prevAll()
                var previous_task_id = '';
                previous_list.each(function () {
                    if ($(this).hasClass('kanban-card')) {
                        previous_task_id = $(this).attr('data-task-id');
                        return false;
                    }
                });

                //next card's task id
                var next_task_id = $(card).next('.kanban-card').attr('data-task-id');
                if (typeof next_task_id == 'undefined') {
                    next_task_id = '';
                }

                //board
                var board_name = $(card).parent('.kanban-content').attr('data-board-name');

                //ajax update request
                var update_position = $.ajax({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    type: 'post',
                    url: task_position,
                    dataType: 'json',
                    data: 'task_id=' + this_task_id + '&previous_task_id=' + previous_task_id +
                        '&next_task_id=' + next_task_id + '&status=' + board_name,
                });
            });
    }
}
if ($("#js-tasks-kanban-wrapper").length) {
    NXTasksKanban();
}

/**--------------------------------------------------------------------------------------
 * [LEADS - SHOW] 
 * @description: js on lead card
 * -------------------------------------------------------------------------------------*/
function NXLeadAttachFiles() {

    $("#fileupload_lead").dropzone({
        url: "/fileupload",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        init: function () {
            this.on("error", function (file, message, xhr) {

                //is there a message from backend [abort() response]
                if (typeof xhr != 'undefined' && typeof xhr.response != 'undefined') {
                    var error = $.parseJSON(xhr.response);
                    var message = error.notification.value;
                }

                //any other message
                var message = (typeof message == 'undefined' || message == '' ||
                    typeof message == 'object') ? NXLANG.generic_error : message;

                //error message
                NX.notification({
                    type: 'error',
                    message: message
                });
                //remove the file
                this.removeFile(file);
            });
        },
        success: function (file, response) {
            //get the priview box dom elemen
            var $preview = $(file.previewElement);
            //create a hidden form field for this file
            $preview.append('<input type="hidden" name="attachments[' + response.uniqueid +
                ']"  value="' + response.filename + '">');
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [MILESTONE PAGE] 
 * @description: drag and drop table rows
 * -------------------------------------------------------------------------------------*/
function NXMilestonesDragDrop() {

    if ($("#js-trigger-milestones-sorting").length) {
        /*----------------------------------------------------------------
         * drag and drop milestone positions
         *--------------------------------------------------------------*/
        var container = document.getElementById('milestones-td-container');

        var stagesDraggable = dragula([container]);

        //make every board dragable area
        stagesDraggable.on('drag', function (stage) {
            stage.classList.add('is-moving');
        });
        stagesDraggable.on('dragend', function (stage) {
            stage.classList.remove('is-moving');
            window.setTimeout(function () {
                stage.classList.add('is-moved');
                window.setTimeout(function () {
                    stage.classList.remove('is-moved');
                }, 600);
            }, 100);

            //update the list
            nxAjaxUxRequest($("#milestones-table"));
        });
    }
}
if ($("#js-trigger-milestones-sorting").length) {
    NXMilestones();
}


/**--------------------------------------------------------------------------------------
 * [MILESTONE MODAL] 
 * @description: validation on creating milestone
 * -------------------------------------------------------------------------------------*/
function NXMilestonesCreate() {

    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            milestone_title: "required",
        },
        submitHandler: function (form) {
            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}



/**--------------------------------------------------------------------------------------
 * [NOTES MODAL] 
 * @description: validation on creating notes
 * -------------------------------------------------------------------------------------*/
function NXNotesCreate() {

    nxTinyMCEBasic();

    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            note_title: "required",
            note_description: "required"
        },
        submitHandler: function (form) {

            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}

function NXTimesheetCreate() {

    // initialize tinyMCE if needed (same as notes)
    if (typeof nxTinyMCEBasic === 'function') {
        nxTinyMCEBasic();
    }

    // destroy previous validator
    $("#commonModalForm").validate().destroy();

    // apply new validation rules
    $("#commonModalForm").validate({
        rules: {
            activity_id: "required",
            sub_activity_id: "required",
            date: "required",
            hours: "required"
        },
        submitHandler: function (form) {

            // ajax submit - exact same as notes
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}

/**--------------------------------------------------------------------------------------
 * [LEFT MENU - CLIENTS] 
 * @blade : nav\leftmenu-client.blade.php
 * @description: js for the left menu
 * -------------------------------------------------------------------------------------*/
function NXANavCLient() {
    $(".sidenav-menu-item").has("ul").addClass('has-submenu');
}
if ($("#js-trigger-nav-client").length) {
    NXHomeClient();
}



/**--------------------------------------------------------------------------------------
 * [LEFT MENU - CLIENTS] 
 * @blade : nav\leftmenu-team.blade.php
 * @description: js for the left menu
 * -------------------------------------------------------------------------------------*/
function NXANavTeam() {
    /*----------------------------------------------------------------
     * add special class to menu items that have submenu
     *--------------------------------------------------------------*/
    $(".sidenav-menu-item").has("ul").addClass('has-submenu');


    /*----------------------------------------------------------------
     * left menu scroll
     *---------------------------------------------------------------*/
    $(document).on('click', '.sidebartoggler ', function () {
        //scroll mini menu back to top
        document.getElementById('main-scroll-sidebar').scrollTop = 0;
    });



    /*----------------------------------------------------------------
     * left menu toltip
     *---------------------------------------------------------------*/
    if ($('body').hasClass('mini-sidebar')) {
        $(".menu-with-tooltip").addClass('menu-tooltip');
    } else {
        $(".menu-with-tooltip").removeClass('menu-tooltip');
    }
    $('.menu-tooltip').tooltip({
        trigger: 'hover',
        placement: 'right',
        template: '<div class="tooltip menu-tooltips" role="tooltip"><div class="arrow"></div><div class="tooltip-inner"></div></div>'
    });
    $(document).on('click', '.menu-tooltip', function () {
        $('.menu-tooltip menu-with-tooltip').tooltip("hide");
    });
}
if ($("#js-trigger-nav-team").length) {
    NXANavTeam();
    nxMainLeftMenuScroll();
}



/**--------------------------------------------------------------------------------------
 * [STRIPE BUTTON] 
 * @description: geneate button shown on invoice page
 * -------------------------------------------------------------------------------------*/
function NXStripePaymentButton() {

    //get api keys
    var stripe_api_key = $("#js-pay-stripe").attr('data-key');
    var payment_session = $("#js-pay-stripe").attr('data-session');

    //redirect user to checkout page
    $(document).on('click', '#invoice-stripe-payment-button', function () {
        //set stripe public ket
        var stripe = Stripe(stripe_api_key);
        //redirect to stripe checkout page
        stripe.redirectToCheckout({
            sessionId: payment_session
        }).then(function (result) {
            //an error occured and stripe could not redirect
        });
    });
}


/**--------------------------------------------------------------------------------------
 * [PAYMENT MODAL] 
 * @description: validation for creating a new payment
 * -------------------------------------------------------------------------------------*/
function NXPayementCreate() {
    //validate
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            payment_invoiceid: "required",
            payment_amount: "required",
            payment_date: "required",
            payment_gateway: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [PROJECT DETAILS] 
 * @description: editing project details on project page
 * -------------------------------------------------------------------------------------*/
function NXProjectDetails() {

    //editor variables
    NX.project_description = $("#project-description");
    NX.project_description_original_text = $("#project-description").html();
    NX.project_descrition_selector = '#project-description';
    NX.project_description_submit = $("#project-description-submit")
    NX.project_description_edit = $("#project-description-edit")
    NX.project_description_height = $("#project-description").outerHeight();
    NX.project_details_tags_edit = $("#project-details-edit-tags")
    NX.project_details_tags = $("#project-details-tags")

    //edit button clicked
    $(document).on('click', '#project-description-button-edit', function () {
        NX.project_description_edit.hide();
        NX.project_description.addClass('tinymce-textarea');
        NX.project_details_tags.hide();
        NX.project_details_tags_edit.show();
        NX.project_description_submit.show();
        nxTinyMCEBasic(NX.project_description_height, NX.project_descrition_selector);
    });

    //cancel button clicked
    $(document).on('click', '#project-description-button-cancel', function () {
        NX.project_description.removeClass('tinymce-textarea');
        NX.project_description_submit.hide();
        NX.project_description_edit.show();
        NX.project_details_tags.show();
        NX.project_details_tags_edit.hide();
        NX.project_description.html(NX.project_description_original_text);
        tinymce.remove();
    });
    //save button clicked
    $(document).on('click', '#project-description-button-save', function () {
        try {
            $("#description").val(tinymce.activeEditor.getContent());
        } catch (err) { }
        //unbind events
        $(this).off("click");
        $("#project-description-button-edit").off("click");
        $("#project-description-button-cancel").off("click");
        //make request
        nxAjaxUxRequest($(this));
        tinymce.remove();
    });
}


/**--------------------------------------------------------------------------------------
 * [PROJECT - DYNAMIC] 
 * @description: show dynamic project pages
 * -------------------------------------------------------------------------------------*/
if ($("#dynamic-project-content").length) {
    nxAjaxUxRequest($("#dynamic-project-content"));
}


/**--------------------------------------------------------------------------------------
 * [LEFT MENU - CLIENTS] 
 * @blade : nav\leftmenu-client.blade.php
 * @description: js for the left menu
 * -------------------------------------------------------------------------------------*/
function NXANavCLient() {
    $(".sidenav-menu-item").has("ul").addClass('has-submenu');
}
if ($("#js-trigger-nav-client").length) {
    NXHomeClient();
}


/**--------------------------------------------------------------------------------------
 * [PROJECT - CHARTS] 
 * @description: render charts of project page
 * -------------------------------------------------------------------------------------*/
if ($("#project_details").length) {
    var progress = $("#project_details").attr('data-progress');
    //set color
    var chart = c3.generate({
        bindto: '#project_progress_chart',
        data: {
            columns: [
                ['data', progress]
            ],
            type: 'gauge'
        },
        color: {
            pattern: ['#24d2b5']
        },
        gauge: {
            width: 22,
        },
        size: {
            height: 90,
            width: 150
        }
    });
}


/**--------------------------------------------------------------------------------------
 * PROJECT - MODAL] 
 * @description: edit projects modal
 * -------------------------------------------------------------------------------------*/
function NXAddEditProject() {


    //page section
    var page_section = $("#js-projects-modal-add-edit").attr('data-section');


    //reset editor
    nxTinyMCEBasic();

    //progress slider
    var progress = document.getElementById('edit_project_progress_bar');
    noUiSlider.create(progress, {
        start: [NX.varInitialProjectProgress],
        connect: true,
        step: 1,
        range: {
            'min': 0,
            'max': 100
        }
    });
    //set display and hidden form field values
    var project_progress_input = document.getElementById('project_progress');
    var project_progress_display = document.getElementById('edit_project_progress_display');
    progress.noUiSlider.on('update', function (values, handle) {
        project_progress_display.innerHTML = values[handle];
        project_progress_input.value = values[handle];
    });



    /** ----------------------------------------------------------
     * create project - form validation
     * ---------------------------------------------------------*/
    if (page_section == 'create') {
        $("#commonModalForm").validate().destroy();
        $("#commonModalForm").validate({
            rules: {
                project_title: "required",
                project_clientid: "required",
                project_categoryid: "required",
                project_date_start: "required",
            },
            submitHandler: function (form) {
                //ajax form, so initiate ajax request here
                nxAjaxUxRequest($("#commonModalSubmitButton"));
            }
        });
    }


    /** ----------------------------------------------------------
     * edit project - form validation
     * ---------------------------------------------------------*/
    if (page_section == 'edit') {
        $("#commonModalForm").validate().destroy();
        $("#commonModalForm").validate({
            rules: {
                project_title: "required",
                project_categoryid: "required",
                project_date_start: "required",
            },
            submitHandler: function (form) {
                //ajax form, so initiate ajax request here
                nxAjaxUxRequest($("#commonModalSubmitButton"));
            }
        });
    }


    /** ----------------------------------------------------------
     * sanity - ensure views are checked also
     * ---------------------------------------------------------*/
    $("#clientperm_tasks_create, #clientperm_tasks_collaborate").on("change", function () {
        if ($(this).is(":checked")) {
            $("#clientperm_tasks_view").prop('checked', true);
        }
    });
    $("#clientperm_tasks_view").on("change", function () {
        if (!$(this).is(":checked")) {
            $("#clientperm_tasks_collaborate").prop('checked', false);
            $("#clientperm_tasks_create").prop('checked', false);
        }
    });


    /** ----------------------------------------------------------
     * clean up lead value field - strip symbols and none numric
     * ---------------------------------------------------------*/
    $(document).on('click', '#commonModalSubmitButton', function () {
        if ($('#project_billing_rate').length) {
            var project_billing_rate = $("#project_billing_rate").val();
            $("#project_billing_rate").val(project_billing_rate.replace(/[^0-9.]/g, ""));
        }
    });


    /** ----------------------------------------------------------
     * select2 firefox fix
     * ---------------------------------------------------------*/
    $('#project_clientid').select2({
        dropdownParent: $('#commonModal')
    });
}


/**--------------------------------------------------------------------------------------
 * CLIENT - MODAL] 
 * @description: edit client modal
 * -------------------------------------------------------------------------------------*/
function NXAddEditClients() {
    //page
    var page_section = $("#js-trigger-clients-modal-add-edit").attr('data-payload');
    //validate create clients
    if (page_section == 'create') {
        $("#commonModalForm").validate().destroy();
        $("#commonModalForm").validate({
            rules: {
                client_company_name: "required",
                first_name: "required",
                last_name: "required",
                email: "required",
            },
            submitHandler: function (form) {
                //ajax form, so initiate ajax request here
                nxAjaxUxRequest($("#commonModalSubmitButton"));
            }
        });
    }


    //edit client
    if (page_section == 'edit') {
        //show address section by default
        $("#add_client_address_section").show();
        $("#add_client_other_details").show();
        $("#commonModalForm").validate().destroy();
        $("#commonModalForm").validate({
            rules: {
                client_company_name: "required",
            },
            submitHandler: function (form) {

                //ajax form, so initiate ajax request here
                nxAjaxUxRequest($("#commonModalSubmitButton"));
            }
        });
    }
}


/**--------------------------------------------------------------------------------------
 * [SETUP WIZARD]
 * @description: admin details section - form validation
 * -------------------------------------------------------------------------------------*/
function NXSetupAdmin() {
    $("#setupForm").validate({
        rules: {
            first_name: "required",
            last_name: "required",
            email: "required",
            password: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#continueButton"));
        }
    });
}

/**--------------------------------------------------------------------------------------
 * [SETUP WIZARD]
 * @description: database details section - form validation
 * -------------------------------------------------------------------------------------*/
function NXSetupDatabase() {
    $("#setupForm").validate({
        rules: {
            database_host: "required",
            database_port: "required",
            database_name: "required",
            database_username: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#continueButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [SETUP WIZARD]
 * @description: database details section - form validation
 * -------------------------------------------------------------------------------------*/
function NXSetupSettings() {
    $("#setupForm").validate({
        rules: {
            settings_company_name: "required",
            settings_system_timezone: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#continueButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [TAGS MODAL]
 * @description: add tags form validation
 * -------------------------------------------------------------------------------------*/
function NXTagsCreate() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            tag_title: "required",
            tagresource_type: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [TAGS MENU]
 * @description: trigger fortags page
 * -------------------------------------------------------------------------------------*/
function NXTagsMenu() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            tag_title: "required",
            tagresource_type: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [TAGS MENU]
 * @description: trigger fortags page
 * -------------------------------------------------------------------------------------*/
function NXTeamCreate() {
    $("#password, #password_confirmation").val('');
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            first_name: 'required',
            last_name: 'required',
            email: 'required',
            role_id: 'required'
        },
        submitHandler: function (form) {

            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [TICKET COMPOSE] 
 * @description: create new ticket
 * -------------------------------------------------------------------------------------*/
if ($("#ticket-compose-form").length) {

    //variable
    var user_type = $("#ticket-compose-form").attr('data-user-type');


    //validate
    if (user_type == 'client') {
        $("#ticket-compose-form").validate({
            rules: {
                ticket_categoryid: "required",
                ticket_subject: "required",
                ticket_message: "required",
            },
            submitHandler: function (form) {
                //ajax form, so initiate ajax request here
                nxAjaxUxRequest($("#ticket-compose-form-button"));
            }
        });
    }

    if (user_type == 'team') {
        $("#ticket-compose-form").validate({
            rules: {
                ticket_categoryid: "required",
                ticket_subject: "required",
                ticket_message: "required",
                ticket_clientid: "required",
                ticket_priority: "required",
            },
            submitHandler: function (form) {
                //ajax form, so initiate ajax request here
                nxAjaxUxRequest($("#ticket-compose-form-button"));
            }
        });
    }

    //fileupload
    $("#fileupload_ticket").dropzone({
        url: "/fileupload",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        init: function () {
            this.on("error", function (file, message, xhr) {

                //is there a message from backend [abort() response]
                if (typeof xhr != 'undefined' && typeof xhr.response != 'undefined') {
                    var error = $.parseJSON(xhr.response);
                    var message = error.notification.value;
                }

                //any other message
                var message = (typeof message == 'undefined' || message == '' ||
                    typeof message == 'object') ? NXLANG.generic_error : message;

                //error message
                NX.notification({
                    type: 'error',
                    message: message
                });
                //remove the file
                this.removeFile(file);
            });
        },
        success: function (file, response) {
            //get the priview box dom elemen
            var $preview = $(file.previewElement);
            //create a hidden form field for this file
            $preview.append('<input type="hidden" name="attachments[' + response.uniqueid +
                ']"  value="' + response.filename + '">');
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [TICKETS EDIT]
 * @description: validation for tickets page
 * -------------------------------------------------------------------------------------*/
function NXTicketEdit() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            ticket_categoryid: "required",
            ticket_subject: "required",
            ticket_message: "required",
            ticket_clientid: "required",
            ticket_priority: "required",
        },
        submitHandler: function (form) {
            //ajax form, so initiate ajax request here
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [TICKETS EDIT]
 * @description: validation for tickets page
 * -------------------------------------------------------------------------------------*/
if ($("#ticket-editor").length) {
    $("#editTicketMessage").validate({
        rules: {

        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#editTicketMessageButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [CLIENT DYNAMIC]
 * @description: load dynamic client page contact
 * -------------------------------------------------------------------------------------*/
if ($("#dynamic-client-content").length) {
    nxAjaxUxRequest($("#dynamic-client-content"));
}

/**--------------------------------------------------------------------------------------
 * [TICKETS REPLY]
 * @description: validation for tickets reply modal
 * -------------------------------------------------------------------------------------*/
function NXTicketReplay() {
    //file upload
    $("#fileupload_ticket_reply").dropzone({
        url: "/fileupload",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        init: function () {
            this.on("error", function (file, message, xhr) {

                //is there a message from backend [abort() response]
                if (typeof xhr != 'undefined' && typeof xhr.response != 'undefined') {
                    var error = $.parseJSON(xhr.response);
                    var message = error.notification.value;
                }

                //any other message
                var message = (typeof message == 'undefined' || message == '' ||
                    typeof message == 'object') ? NXLANG.generic_error : message;

                //error message
                NX.notification({
                    type: 'error',
                    message: message
                });
                //remove the file
                this.removeFile(file);
            });
        },
        success: function (file, response) {
            //get the priview box dom elemen
            var $preview = $(file.previewElement);
            //create a hidden form field for this file
            $preview.append('<input type="hidden" name="attachments[' + response.uniqueid +
                ']"  value="' + response.filename + '">');
        }
    });

    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            ticketreply_text: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}




/**--------------------------------------------------------------------------------------
 * [USER - UPDATE AVATAR]
 * @description: validation for user avatar modal
 * -------------------------------------------------------------------------------------*/
function NXUserUpdateAvatar() {

    //upload avatar
    $("#fileupload_avatar").dropzone({
        url: "/avatarupload",
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        maxFiles: 1,
        maxFilesize: 2, // MB
        acceptedFiles: 'image/jpeg, image/png',
        thumbnailWidth: null,
        thumbnailHeight: null,
        init: function () {
            this.on("error", function (file, message, xhr) {

                //is there a message from backend [abort() response]
                if (typeof xhr != 'undefined' && typeof xhr.response != 'undefined') {
                    var error = $.parseJSON(xhr.response);
                    var message = error.notification.value;
                }

                //any other message
                message = (typeof message == 'undefined' || message == '' ||
                    typeof message == 'object') ? NXLANG.generic_error : message;

                //error message
                NX.notification({
                    type: 'error',
                    message: message
                });
                //remove the file
                this.removeFile(file);
            });
        },
        success: function (file, response) {
            //get the priview box dom elemen
            var $preview = $(file.previewElement);
            //create a hidden form field for this file
            $preview.append('<input type="hidden" name="avatar_filename"  value="' + response.filename + '">');
            $preview.append('<input type="hidden" name="avatar_directory"  value="' + response.uniqueid + '">');
        }
    });


    //validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {},
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });

}


/**--------------------------------------------------------------------------------------
 * [USER - UPDATE PASSWORD]
 * @description: validation for user update passwod
 * -------------------------------------------------------------------------------------*/
function NXUserUpdatePassword() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            password: {
                minlength: 6,
                required: true,
            },
            password_confirmation: {
                equalTo: "#password"
            },
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS DYNAMIC]
 * @description: settings dynamic content
 * -------------------------------------------------------------------------------------*/
if ($("#dynamic-settings-content").length) {
    nxAjaxUxRequest($("#dynamic-settings-content"));
}



/**--------------------------------------------------------------------------------------
 * [SETTINGS - KNOWLDGEBASE]
 * @description: validation for KNOWLEDGEBASE
 * -------------------------------------------------------------------------------------*/
function NXSettingsKnowledgebase() {


    //formvalidation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            kbcategory_title: "required"
        },
        submitHandler: function (form) {
            //ajax request
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });



    //icon selection
    $(".js-icon-selector").on('click', function () {
        var value = $(this).attr('data-val');
        //reset active
        $(".js-icon-selector").removeClass('active');
        $(this).addClass('active');
        //set input value
        $("#kbcategory_icon").val(value);
        //change display
        $("#icon-selector-display").removeClass();
        $("#icon-selector-display").addClass(value);
        //toggle whole section
        $("#category_display_icons_section").toggle();
    });


    //toggle icons
    $(".js-switch-toggle-icons").on('click', function () {
        $("#category_display_icons_section").toggle();
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - KNOWLDGEBASE]
 * @description: drag and drop for categories
 * -------------------------------------------------------------------------------------*/
function NXSettingsKnowledgebaseCategories() {

    //replace action button
    $(".parent-page-actions").html('');
    $("#list-page-actions").prependTo(".parent-page-actions");


    //drag and drop categories
    var container = document.getElementById('categories-td-container');

    var stagesDraggable = dragula([container]);


    //make every board dragable area
    stagesDraggable.on('drag', function (stage) {
        // add 'is-moving' class to element being dragged
        stage.classList.add('is-moving');
    });
    stagesDraggable.on('dragend', function (stage) {
        // remove 'is-moving' class from element after dragging has stopped
        stage.classList.remove('is-moving');
        // add the 'is-moved' class for 600ms then remove it
        window.setTimeout(function () {
            stage.classList.add('is-moved');
            window.setTimeout(function () {
                stage.classList.remove('is-moved');
            }, 600);
        }, 100);

        //update the list
        nxAjaxUxRequest($("#knowledgebase-categories"));

    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - LEAD STATUS]
 * @description: form aldation for lead status
 * -------------------------------------------------------------------------------------*/
function NXSettingsLeadStatus() {


    //change lead color - update form field
    $(document).on('change', '.leadstatus_colors', function () {
        if (this.checked) {
            $("#leadstatus_color").val($(this).val());
        }
    });


    //create status - form validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            leadstatus_title: "required"
        },
        submitHandler: function (form) {
            //set selector color
            $(".leadstatus_colors").each(function () {
                if (this.checked) {
                    $("#leadstatus_color").val($(this).val());
                }
            });
            //ajax request
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });

}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - LEAD DRAG & DROP]
 * @description: drag and drop for leads
 * -------------------------------------------------------------------------------------*/
function NXSettingsLeadDragDrop() {

    //replace action buttons
    $(".parent-page-actions").html('');
    $("#list-page-actions").prependTo(".parent-page-actions");

    //drag and drop lead positions
    var container = document.getElementById('status-td-container');
    var stagesDraggable = dragula([container]);

    //make every board dragable area
    stagesDraggable.on('drag', function (stage) {
        // add 'is-moving' class to element being dragged
        stage.classList.add('is-moving');
    });
    stagesDraggable.on('dragend', function (stage) {
        // remove 'is-moving' class from element after dragging has stopped
        stage.classList.remove('is-moving');
        // add the 'is-moved' class for 600ms then remove it
        window.setTimeout(function () {
            stage.classList.add('is-moved');
            window.setTimeout(function () {
                stage.classList.remove('is-moved');
            }, 600);
        }, 100);

        //update the list
        nxAjaxUxRequest($("#lead-stages"));

    });
}



/**--------------------------------------------------------------------------------------
 * [SETTINGS - UPLOAD LOGO]
 * @description: apload app logo
 * -------------------------------------------------------------------------------------*/
function NXSettingsLogo() {

    //set variables and payload
    var logo_size = $("#js-settings-logos-modal").attr('data-size');

    //upload logo
    $("#fileupload_single_image").dropzone({
        url: "/upload-app-logo?logo_size=" + logo_size,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        maxFiles: 1,
        maxFilesize: 2, // MB
        acceptedFiles: 'image/jpeg, image/png',
        thumbnailWidth: null,
        thumbnailHeight: null,
        init: function () {
            this.on("error", function (file, message, xhr) {

                //is there a message from backend [abort() response]
                if (typeof xhr != 'undefined' && typeof xhr.response != 'undefined') {
                    var error = $.parseJSON(xhr.response);
                    var message = error.notification.value;
                }

                //any other message
                var message = (typeof message == 'undefined' || message == '' ||
                    typeof message == 'object') ? NXLANG.generic_error : message;

                //error message
                NX.notification({
                    type: 'error',
                    message: message
                });
                //remove the file
                this.removeFile(file);
            });
        },
        success: function (file, response) {
            //get the priview box dom elemen
            var $preview = $(file.previewElement);
            //create a hidden form field for this file
            $preview.append('<input type="hidden" name="logo_filename"  value="' + response
                .filename + '">');
            $preview.append('<input type="hidden" name="logo_directory"  value="' + response
                .uniqueid + '">');
            $preview.append('<input type="hidden" name="logo_size"  value="' + response
                .logo_size + '">');
        }
    });


    //upload logo - form validation
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {},
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - MILESTONES]
 * @description: Add edit
 * -------------------------------------------------------------------------------------*/
function NXSettingsMilestones() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            milestonecategory_title: "required"
        },
        submitHandler: function (form) {
            //ajax request
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - DROP & DROP]
 * @description: Add edit
 * -------------------------------------------------------------------------------------*/
function NXSettingsMilestonesDragDrop() {
    //replace action buttons
    $(".parent-page-actions").html('');
    $("#list-page-actions").prependTo(".parent-page-actions");


    //drag and drop milstone positions
    var container = document.getElementById('milestones-td-container');

    var stagesDraggable = dragula([container]);

    //make every board dragable area
    stagesDraggable.on('drag', function (stage) {
        // add 'is-moving' class to element being dragged
        stage.classList.add('is-moving');
    });
    stagesDraggable.on('dragend', function (stage) {
        // remove 'is-moving' class from element after dragging has stopped
        stage.classList.remove('is-moving');
        // add the 'is-moved' class for 600ms then remove it
        window.setTimeout(function () {
            stage.classList.add('is-moved');
            window.setTimeout(function () {
                stage.classList.remove('is-moved');
            }, 600);
        }, 100);

        //update the list
        nxAjaxUxRequest($("#milestone-stages"));
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - CLIENTS]
 * @description: Add edit
 * -------------------------------------------------------------------------------------*/
function NXSettingsProjectsClients() {

    //sanity - ensure views are checked also
    $("#settings_projects_clientperm_tasks_create, #settings_projects_clientperm_tasks_collaborate").on(
        "change",
        function () {
            if ($(this).is(":checked")) {
                $("#settings_projects_clientperm_tasks_view").prop('checked', true).prop('disabled',
                    true);
            } else {
                if (!$("#settings_projects_clientperm_tasks_create").is(":checked") && !$(
                    "#settings_projects_clientperm_tasks_collaborate")
                    .is(":checked")) {
                    $("#settings_projects_clientperm_tasks_view").prop('disabled', false);
                }
            }
        });
    $("#settings_projects_clientperm_tasks_view").on("change", function () {
        if (!$(this).is(":checked")) {
            $("#settings_projects_clientperm_tasks_collaborate").prop('checked', false);
            $("#settings_projects_clientperm_tasks_create").prop('checked', false);
        }
    });

}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - ROLES]
 * @description: Add edit roles
 * -------------------------------------------------------------------------------------*/
function NXSettingsRoles() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            role_name: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}



/**--------------------------------------------------------------------------------------
 * [SETTINGS - ROLES]
 * @description: Add edit roles
 * -------------------------------------------------------------------------------------*/
function NXSettingsRolesTable() {
    var $actions = $("#list-page-actions");
    $(".parent-page-actions").html('');
    $actions.prependTo(".parent-page-actions");
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - SOURCES]
 * @description: list sources
 * -------------------------------------------------------------------------------------*/
function NXSettingsSources() {
    var $actions = $("#list-page-actions");
    //replace action buttons
    $(".parent-page-actions").html('');
    $actions.prependTo(".parent-page-actions");
}



/**--------------------------------------------------------------------------------------
 * [SETTINGS - SOURCES]
 * @description: Add edit sources
 * -------------------------------------------------------------------------------------*/
function NXSettingsSourcesCreate() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            leadsources_title: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}

/**--------------------------------------------------------------------------------------
 * [SETTINGS - TAXES]
 * @description: list taxes
 * -------------------------------------------------------------------------------------*/
function NXSettingsTaxes() {
    var $actions = $("#list-page-actions");
    //replace action buttons
    $(".parent-page-actions").html('');
    $actions.prependTo(".parent-page-actions");
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - TAXES]
 * @description: Add edit taxes
 * -------------------------------------------------------------------------------------*/
function NXSettingsTaxesCreate() {
    $("#commonModalForm").validate().destroy();
    $("#commonModalForm").validate({
        rules: {
            taxrate_name: "required",
            taxrate_value: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}




/**--------------------------------------------------------------------------------------
 * [SETTINGS - UPDATES]
 * @description: check for updates
 * -------------------------------------------------------------------------------------*/
function NXSettingsUpdate() {
    nxAjaxUxRequest($("#updates-checking"));
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - EMAIL TEMPLATES]
 * @description: load email templates editor
 * -------------------------------------------------------------------------------------*/
function NXSettingsEmailTemplates() {

    //text editor
    nxTinyMCEAdvanced(500, '#emailtemplate_body', 'fullpage spellchecker', '');
    setTimeout(function () {
        $("#emailEditWrapper").removeClass('loading');
        $("#emailEditContainer").show();
    }, 1000);


    //fix for validator
    $("#fix-form-email-templates").validate({});
}




/**--------------------------------------------------------------------------------------
 * [SETTINGS - GENERAL]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXSettingsGeneral() {
    $("#settingsFormGeneral").validate({
        rules: {
            settings_system_timezone: "required",
            settings_system_date_format: "required",
            settings_system_datepicker_format: "required",
            settings_system_default_leftmenu: "required",
            settings_system_default_statspanel: "required",
            settings_system_pagination_limits: "required",
            settings_system_kanban_pagination_limits: "required",
            settings_system_currency_symbol: "required",
            settings_system_decimal_separator: "required",
            settings_system_thousand_separator: "required",
            settings_system_currency_position: "required",
            settings_system_close_modals_body_click: "required",
            settings_system_language_default: "required",
            settings_system_language_allow_users_to_change: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - COMPANY]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXSettingsCompany() {
    $("#settingsFormCompany").validate({
        rules: {
            settings_company_name: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}

/**--------------------------------------------------------------------------------------
 * [SETTINGS - FOO]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXSettingsProjectsGeneral() {
    $("#settingsFormProjects").validate({
        rules: {
            settings_projects_default_hourly_rate: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - INVOICES]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXSettingsInvoices() {
    $("#settingsFormInvoices").validate({
        rules: {
            settings_invoices_recurring_grace_period: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}



/**--------------------------------------------------------------------------------------
 * [SETTINGS - PAYPAL]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXSettingsPaypal() {
    $("#settingsFormPaypal").validate({
        rules: {
            settings_paypal_email: "required",
            settings_paypal_currency: "required",
            settings_paypal_display_name: "required",
            settings_stripe_ipn_url: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - BANK]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXSettingsBank() {
    $("#settingsFormBank").validate({
        rules: {
            settings_bank_display_name: "required",
            settings_bank_status: "required"
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - STRIPE]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXSettingsStripe() {
    $("#settingsFormStripe").validate({
        rules: {
            settings_stripe_public_key: "required",
            settings_stripe_secret_key: "required",
            settings_stripe_webhooks_key: "required",
            settings_stripe_currency: "required",
            settings_stripe_display_name: "required",
            settings_stripe_ipn_url: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}


/**--------------------------------------------------------------------------------------
 * [SETTINGS - EMAIL]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXSettingsEmailGeneral() {
    $("#settingsFormEmailGeneral").validate({
        rules: {
            settings_email_from_address: "required",
            settings_email_from_name: "required",
            settings_email_server_type: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}



/**--------------------------------------------------------------------------------------
 * [SETTINGS - EMAIL]
 * @description: form validation
 * -------------------------------------------------------------------------------------*/
function NXSettingsEmailSMTP() {
    $("#settingsFormEmailSMTP").validate({
        rules: {
            settings_email_smtp_host: "required",
            settings_email_smtp_port: "required",
            settings_email_smtp_username: "required",
            settings_email_smtp_password: "required",
            settings_email_smtp_encryption: "required",
        },
        submitHandler: function (form) {
            nxAjaxUxRequest($("#commonModalSubmitButton"));
        }
    });
}