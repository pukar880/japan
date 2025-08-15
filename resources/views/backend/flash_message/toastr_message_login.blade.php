<script>
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "positionClass": "toast-top-left",
        "hideDuration": "1000",
        "fadeIn": 500,
        "fadeOut": 50,
        "timeOut": "3000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };
    @if (Session::get('action_info') == 'success')
        toastr.success('{!!Session::get('message_info')!!}', '{!!Session::get('message_title')!!}');
    @elseif(Session::get('action_info') == 'error')
        toastr.error('{!!Session::get('message_info')!!}','{!!Session::get('message_title')!!}');
    @elseif(Session::get('action_info') == 'warning')
        toastr.warning('{!!Session::get('message_info')!!}','{!!Session::get('message_title')!!}');
    @else
    <?php /* ?>
        toastr.success('{!!Session::get('message_info')!!}', '{!!Session::get('message_title')!!}');
        toastr.success('Flash Message', 'Flash Title', 'toast-top-right');
        toastr.error('Flash Message', 'Flash Title', 'toast-top-right');
        toastr.warning('Flash Message', 'Flash Title', 'toast-top-right');
        toastr.info('Flash Message', 'Flash Title', 'toast-top-right');<?php */ ?>
    @endif

    @if (isset($_SESSION['action_info']) && $_SESSION['action_info'] == 'success')
        toastr.success('{!!$_SESSION['message_info']!!}', '{!!$_SESSION['message_title']!!}');
    @elseif(isset($_SESSION['action_info']) && $_SESSION['action_info'] == 'error')
        toastr.error('{!!$_SESSION['message_info']!!}','{!!$_SESSION['message_title']!!}');
    @elseif(isset($_SESSION['action_info']) && $_SESSION['action_info'] == 'warning')
        toastr.warning('{!!$_SESSION['message_info']!!}','{!!$_SESSION['message_title']!!}');
    @else
    @endif
    <?php
    unset($_SESSION['action_info']);
    unset($_SESSION['message_title']);
    unset($_SESSION['message_info']);
   ?>
</script>
