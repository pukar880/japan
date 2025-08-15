var SnippetLogin = function () {
    var e = $("#m_login"), i = function (e, i, a) {
            var l = $('<div class="m-alert m-alert--outline alert alert-' + i + ' alert-dismissible" role="alert">\t\t\t<button type="button" class="close" data-dismiss="alert" aria-label="Close"></button>\t\t\t<span></span>\t\t</div>');
            e.find(".alert").remove(), l.prependTo(e), mUtil.animateClass(l[0], "fadeIn animated"), l.find("span").html(a)
        },

        a = function () {
            e.removeClass("m-login--forget-password"), e.removeClass("m-login--signup"), e.addClass("m-login--signin"), mUtil.animateClass(e.find(".m-login__signin")[0], "flipInX animated")
        },



        l = function () {
            $("#m_login_forget_password").click(function (i) {
                i.preventDefault(), e.removeClass("m-login--signin"), e.removeClass("m-login--signup"), e.addClass("m-login--forget-password"), mUtil.animateClass(e.find(".m-login__forget-password")[0], "flipInX animated")
            }), $("#m_login_forget_password_cancel").click(function (e) {
                e.preventDefault(), a()
            })
        };
    return {
        init: function () {
            l(), $("#m_login_signin_submit").click(function (e) {
                e.preventDefault();
                var email = $("#contact_no").val();
                var password = $("#password").val();
                var remember = $("#remember").val();
                var a = $(this), l = $(this).closest("form");
                l.validate({
                    rules: {
                        contact_no: {required: !0},
                        password: {required: !0}
                    }
                }),
                l.valid() && (a.addClass("m-loader m-loader--right m-loader--light").attr("disabled", !0), l.ajaxSubmit({
                    type: "POST",
                    url: js_base_url+"/login",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: "contact_no=" + email + "&password=" + password + "&remember=" + remember,
                    success: function (e, t) {
                        console.log('success : e : '+e);
                        console.log('success : t : '+t);
                        // return false;
                        if(e=='unregistered' && t=='success'){
                            setTimeout(function () {
                                a.removeClass("m-loader m-loader--right m-loader--light").attr("disabled", !1), i(l, "danger", "Email / Contact no. not register yet. Please try again.")
                            }, 2e3);
                        }
                        else if(e=='expired' && t=='success'){
                            setTimeout(function () {
                                a.removeClass("m-loader m-loader--right m-loader--light").attr("disabled", !1), i(l, "danger", "You have been expired.")
                            }, 2e3);
                        }
                        else if(e=='suspended' && t=='success'){
                            setTimeout(function () {
                                a.removeClass("m-loader m-loader--right m-loader--light").attr("disabled", !1), i(l, "danger", "You have been suspended.")
                            }, 2e3);
                        }
                        else if(e=='wrong_password' && t=='success'){
                            setTimeout(function () {
                                a.removeClass("m-loader m-loader--right m-loader--light").attr("disabled", !1), i(l, "danger", "Incorrect Password")
                            }, 2e3);
                        }
                        else if(e != 'unregistered' && e != 'suspended' && t=='success'){
                            window.location.href = js_base_url;
                        }
                        else{
                            // return false;
                            setTimeout(function () {
                                a.removeClass("m-loader m-loader--right m-loader--light").attr("disabled", !1), i(l, "danger", "Incorrect email/contact no. or password. Please try again.")
                            }, 2e3);
                        }
                    },
                    error:function (xhr, err, e) {
                        console.log('error : xhr : '+xhr);
                        console.log('error : err : '+err);
                        console.log('error : er : '+e);
                        // return false;
                        setTimeout(function () {
                            a.removeClass("m-loader m-loader--right m-loader--light").attr("disabled", !1), i(l, "danger", "Please do the hard refresh (press ctrl+f5). Then Please try again")
                        }, 2e3);
                    }
                }))
            }),






                $("#m_login_forget_password_submit").click(function (l) {
                    l.preventDefault();
                    var t = $(this), r = $(this).closest("form");
                    r.validate({
                        rules: {
                            email: {
                                required: !0,
                                email: !0
                            }
                        }
                    }), r.valid() && (t.addClass("m-loader m-loader--right m-loader--light").attr("disabled", !0), r.ajaxSubmit({
                        url: "",
                        success: function (l, s, n, o) {
                            setTimeout(function () {
                                t.removeClass("m-loader m-loader--right m-loader--light").attr("disabled", !1), r.clearForm(), r.validate().resetForm(), a();
                                var l = e.find(".m-login__signin form");
                                l.clearForm(), l.validate().resetForm(), i(l, "success", "Cool! Password recovery instruction has been sent to your email.")
                            }, 2e3)
                        }
                    }))
                })
        }
    }
}();
jQuery(document).ready(function () {
    SnippetLogin.init()
});