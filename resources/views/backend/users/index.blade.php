@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}"
      rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/bootstrap-lightbox.min.css')}}" rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/custom.css')}}" rel="stylesheet" type="text/css" />
@include('backend.users.datatable_custom_style')
<style>
</style>
<!-- END PAGE LEVEL PLUGINS -->
@endsection

@section('left-button')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">
                    <a href="{{ url(ADMIN.'/user/add') }}" class="btn green btn-sm btn-outline sbold">
                        <i class="icon-plus"></i> Add New </a>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('right-button')
    <span class="pullRight">
        <a class="btn green btn-sm btn-outline sbold" href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back
        </a>
    </span>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        <i class="icon-list font-dark"></i>
                        <span class="caption-subject bold uppercase"> {{$title ?? ''}}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                    <div class="actions">
                        <a href="javascript:void(0)" id="countchecked" onclick="deleteRows()" class="btn btn-default btn-sm btn-circle delete_option" style="display: none;"><i class="fa fa-trash"></i> Delete</a>
                    </div>
                </div>
                <div class="portlet-body">
                    {{--<div class="table-toolbar">--}}
                        {{--<div class="row">--}}
                            {{--<div class="col-md-6">--}}
                                {{--<div class="btn-group">--}}
                                    {{--<a href="{{ url(ADMIN.'/user/add') }}" class="btn green btn-sm btn-outline sbold">--}}
                                        {{--<i class="icon-plus"></i> Add New </a>--}}
                                {{--</div>--}}
                            {{--</div>--}}
                            {{--<div class="col-md-6">--}}
                            {{--<div class="btn-group pull-right">--}}
                            {{--<button class="btn green  btn-outline dropdown-toggle" data-toggle="dropdown">Tools--}}
                            {{--<i class="fa fa-angle-down"></i>--}}
                            {{--</button>--}}
                            {{--<ul class="dropdown-menu pull-right">--}}
                            {{--<li>--}}
                            {{--<a href="javascript:;">--}}
                            {{--<i class="fa fa-print"></i> Print </a>--}}
                            {{--</li>--}}
                            {{--<li>--}}
                            {{--<a href="javascript:;">--}}
                            {{--<i class="fa fa-file-pdf-o"></i> Save as PDF </a>--}}
                            {{--</li>--}}
                            {{--<li>--}}
                            {{--<a href="javascript:;">--}}
                            {{--<i class="fa fa-file-excel-o"></i> Export to Excel </a>--}}
                            {{--</li>--}}
                            {{--</ul>--}}
                            {{--</div>--}}
                            {{--</div>--}}
                        {{--</div>--}}
                    {{--</div>--}}
                    {{--<hr>--}}
                    <table class="table table-striped table-bordered table-hover table-checkable order-column"
                           id="data-table">
                        <thead>
                        <tr>
                            <th class="table-checkbox" style="width: 1px;">
                                <input type="checkbox" class="group-checkable" data-set="#data-table .checkboxes"/>
                            </th>
                            <th> Image</th>
                            <th style="text-align: left;"> Name</th>
                            <th style="text-align: left;"> Email</th>
                            <th style="text-align: left;"> Contact</th>
                            <th style="text-align: left;"> Role</th>
                            <th style="width: 80px;"> Status</th>
                            <th style="width: 45px;"> Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $val)
                            <tr id="tr_{{\App\Libraries\Globallibrary::encode($val->id)}}">
                                <td>
                                    @if(isset($val->role_id) && !in_array($val->role_id,[1]))
                                        <input type="checkbox" name="row_sel[]" class="checkboxes row_sel" value="{{ $val->id }}" id="row_sel_{{ $val->id }}"/>
                                    @endif
                                </td>
                                <td>
                                    <div class="fileinput-new thumbnail" style="width: 50px; text-align: center;">
                                        <?php $myfile = (isset($val->image)) ? $val->image : ''?>

                                                @if (File::exists($myfile))
                                                <a data-toggle="lightbox" href="#demoLightbox_{{$val->id}}"><img src="{!! url($myfile) !!}" class="img-responsive"/></a>
                                                    <div id="demoLightbox_{{$val->id}}" class="lightbox fade" tabindex="-1"
                                                         role="dialog" aria-hidden="true">
                                                        <div class="lightbox-dialog">
                                                            <div class="lightbox-content">
                                                                <img src="{!! url($myfile) !!}">
                                                                <div class="lightbox-caption">
                                                                    {{$val->name ?? '' }}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <img src="{{ url(COMPANY_DEFAULT_IMAGE)}}" class="img-responsive" alt=""/>
                                                @endif

                                    </div></td>
                                <td style="text-align: left;"> <a href="{{ url(ADMIN.'/user/edit/'.\App\Libraries\Globallibrary::encode($val->id)) }}">{{$val->name ?? '' }}</a> </td>
                                <td style="text-align: left;"> {{$val->email ?? '' }} </td>
                                <td style="text-align: left;"> {{$val->contact_no ?? '' }} </td>
                                <td style="text-align: left;">
                                    <?php
                                       if($val->role_id == 1){
                                           $role_color = 'role_1';
                                       }elseif($val->role_id == 2){
                                           $role_color = 'role_2';
                                       }elseif($val->role_id == 3){
                                           $role_color = 'role_3';
                                       }elseif($val->role_id == 4){
                                           $role_color = 'role_4';
                                       }elseif($val->role_id == 5){
                                           $role_color = 'role_5';
                                       }else{
                                           $role_color = 'default';
                                       }
                                    ?>
                                    <span class="badge badge-{{$role_color}}"> {{$val->role_name  }} </span>

                                </td>
                                <td><span id="status_place_{{\App\Libraries\Globallibrary::encode($val->id)}}">
                                    @if($val->id != 1)
                                        @if($val->role_id==4)
                                            @if($val->license_expired_date>=date('Y-m-d'))
                                            <a class="stat font-green" href="#confirmStatus"
                                               data-status="0"
                                               data-ids="{{\App\Libraries\Globallibrary::encode($val->id)}}"
                                               {{--data-ids="{{$val->id}}"--}}
                                               data-user="{{ $val->name ?? ''}}"
                                               data-rel="status"
                                               data-toggle="modal"
                                               data-title="Change Status"
                                               data-message='Are you sure you want to change status for this User "{{ $val->name ?? '' }}" ?'><span
                                                        class="label label-sm label-success">Active</span></a>
                                            @else
                                                <a class="stat font-red-thunderbird" href="#confirmStatus"
                                                data-status="1"
                                                data-ids="{{\App\Libraries\Globallibrary::encode($val->id)}}"
                                                {{--data-ids="{{$val->id}}"--}}
                                                data-user="{{ $val->name ?? '' }}"
                                                data-rel="status"
                                                data-toggle="modal"
                                                data-title="Change Status"
                                                data-message='Are you sure you want to change status for this Users "{{ $val->name ?? '' }}" ?'><span
                                                            class="label label-sm label-danger">Inactive</span></a>
                                            @endif
                                        @else
                                            @if(isset($val->status) && $val->status==1)
                                                <a class="stat font-green" href="#confirmStatus"
                                                data-status="0"
                                                data-ids="{{\App\Libraries\Globallibrary::encode($val->id)}}"
                                                {{--data-ids="{{$val->id}}"--}}
                                                data-user="{{ $val->name ?? ''}}"
                                                data-rel="status"
                                                data-toggle="modal"
                                                data-title="Change Status"
                                                data-message='Are you sure you want to change status for this User "{{ $val->name ?? '' }}" ?'><span
                                                            class="label label-sm label-success">Active</span></a>
                                            @else
                                                <a class="stat font-red-thunderbird" href="#confirmStatus"
                                                data-status="1"
                                                data-ids="{{\App\Libraries\Globallibrary::encode($val->id)}}"
                                                {{--data-ids="{{$val->id}}"--}}
                                                data-user="{{ $val->name ?? '' }}"
                                                data-rel="status"
                                                data-toggle="modal"
                                                data-title="Change Status"
                                                data-message='Are you sure you want to change status for this Users "{{ $val->name ?? '' }}" ?'><span
                                                            class="label label-sm label-danger">Inactive</span></a>
                                            @endif
                                        @endif

                                    @endif
                                    </span>
                                </td>

                                <td>
                                    <div class="btn-group pull-right">
                                        <button class="btn green  btn-outline dropdown-toggle"
                                                data-toggle="dropdown">
                                            Actions
                                            <i class="fa fa-angle-down"></i>
                                        </button>
                                        <ul class="dropdown-menu pull-right">

                                            <li>
                                                <a href="{{ url(ADMIN.'/user/viewdetail/'.\App\Libraries\Globallibrary::encode($val->id)) }}">
                                                    <i class="icon-user"></i> View Profile </a>
                                            </li>
                                            <li>
                                                <a href="{{ url(ADMIN.'/user/edit/'.\App\Libraries\Globallibrary::encode($val->id)) }}">
                                                    <i class="fa fa-edit"></i> Edit </a>
                                            </li>
                                            <li>
                                                <a href="{{ url(ADMIN.'/user/change_user_profile_password/'.\App\Libraries\Globallibrary::encode($val->id)) }}">
                                                    <i class="fa fa-key"></i> Change Password </a>
                                            </li>
                                            <li>
                                                <a href="{{ url(ADMIN.'/user/change_user_profile_image/'.\App\Libraries\Globallibrary::encode($val->id)) }}">
                                                    <i class="fa fa-image"></i> Change Profile Image </a>
                                            </li>
                                            <li>
                                                @if(isset($val->role_id) && !in_array($val->role_id,[1,2]))
                                                <span id="action_place_{{\App\Libraries\Globallibrary::encode($val->id)}}">
                                                    @if(isset($val->status) && $val->status==1)
                                                        <a href="#confirmStatus"
                                                           data-status="0"
                                                           data-ids="{{\App\Libraries\Globallibrary::encode($val->id)}}"
                                                           data-user="{{ $val->name ?? '' }}"
                                                           data-rel="delete"
                                                           data-toggle="modal"
                                                           data-title="Terminate {{ $val->name or 'User' }} ?"
                                                           data-message='Are you sure you want to terminate for this User "{{ $val->name ?? '' }}" ?'>
                                                            <i class="fa fa-trash"></i> Terminate </a>
                                                    @else
                                                        <a href="#confirmStatus"
                                                           data-status="1"
                                                           data-ids="{{\App\Libraries\Globallibrary::encode($val->id)}}"
                                                           data-user="{{ $val->name ?? '' }}"
                                                           data-rel="delete"
                                                           data-toggle="modal"
                                                           data-title="Restore {{ $val->name ?? 'User' }} ?"
                                                           data-message='Are you sure you want to restore for this Users "{{ $val->name ?? '' }}" ?'>
                                                           <i class="fa fa-trash"></i> Restore </a>
                                                    @endif
                                                </span>
                                                @endif


                                                {{--@if(isset($val->status) && $val->status==1)--}}
                                                    {{--<a href="#confirmDelete"--}}
                                                       {{--data-ids="{{\App\Libraries\Globallibrary::encode($val->id)}}"--}}
                                                       {{--data-user="{{ $val->name ?? '' }}" data-rel="delete"--}}
                                                       {{--data-toggle="modal"--}}
                                                       {{--data-title="Delete {{ $val->name ?? 'User' }}"--}}
                                                       {{--data-message='Are you sure you want to delete this row ?'>--}}
                                                        {{--<i class="fa fa-trash"></i> Delete </a>--}}
                                                {{--@else--}}
                                                    {{--<a href="#confirmDelete"--}}
                                                       {{--data-ids="{{\App\Libraries\Globallibrary::encode($val->id)}}"--}}
                                                       {{--data-user="{{ $val->name ?? '' }}" data-rel="delete"--}}
                                                       {{--data-toggle="modal"--}}
                                                       {{--data-title="Delete {{ $val->name ?? 'User' }}"--}}
                                                       {{--data-message='Are you sure you want to delete this row ?'>--}}
                                                        {{--<i class="fa fa-trash"></i> Restore </a>--}}
                                                {{--@endif--}}

                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>

                    </table>
                    @include('backend.users.record_info_display')
                    @include('backend.users.pagination')
                </div>
            </div>
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
    </div>

    @include('backend.users.warning_modal')
    @include('backend.users.ajax_confirm_delete_checkbox_modal')

    @include('backend.users.ajax_confirm_delete_modal')
    @include('backend.users.ajax_confirm_status_change_modal')


    @endsection

    @section('script')
            <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/scripts/datatable.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.js')}}"
            type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/table-datatables-fixedheader.min.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    <script src="{{url('resources/views/backend/users/ajax.js')}}" type="text/javascript"></script>
    @include('backend.users.table-datatables-managed-min-js')
    <script src="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/bootstrap-lightbox.min.js')}}"
            type="text/javascript"></script>
    <script>
        function pageReload() {
            location.reload();
        }
        $("#btnRefresh").click(function () {
//            $('#data-table').DataTable().ajax.reload();
            location.reload();
            toastr.success('Reloaded', '', positionsClass);
        });

        function warning_modal_show(message) {
            $('.warning_title').html('Warning!');
            $('.warning_desc').html(message);
            $('#warning_modal').modal('show');
        }

        $(document).ready(function () {
            let html = '<select name="paginate" id="mypaginate" class="form-control input-sm input-xsmall input-inline" onchange="return optioncheck(this.value);">';
            @if(isset($page_limit) && !empty($page_limit))
                    @foreach($page_limit as $val)
                    html += '<option value="{{$val->limit_no}}" @if(isset($limit) && $limit==$val->limit_no) selected @endif>{{$val->limit_no}}</option>';
            @endforeach
                    @endif
                    html += '</select> <span class="selectedItemsNumber btn btn-transparent dark btn-outline btn-sm active" style="display: none;"></span>';
            $('.dataTables_length').replaceWith(html);
        });
        function optioncheck(val) {
            location.href = js_base_url + "/user/list?limit=" + val;
        }

        $(".row_sel").change(function () {
            if($('.row_sel:checked').length > 0){
                $('.selectedItemsNumber').show();
                $('.selectedItemsNumber').html($('.row_sel:checked').length + ' rows selected');
                $('.delete_option').show();
            }else {
                $('.selectedItemsNumber').hide();
                $('.delete_option').hide();
            }
        });


        function deleteRows() {
            selected_row = [];
//    alert($('.row_sel:checked').length);
//    console.log($('.row_sel:checked').length);
            if ($('.row_sel:checked').length == 0) {
                $('#checkRow').modal('show');
                warning_modal_show('Please select anyone to process...');
            }
            else {
                $('input.row_sel:checkbox:checked').each(function () {
                    selected_row.push($(this).val());
                });
//                console.log(selected_row);
//                return false;
                $('#deleteMessageBox').modal('show');
            }
        }

        $(function () {
            <!-- Form confirm (yes/ok) handler, submits form -->
            $('#deleteMessageBox').find('.modal-footer #confirm_yes').on('click', function () {
                $.ajax({
                    type: "POST",
                    url: js_base_url + "/user/delete_selected",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {'selected_row': selected_row},

                    success: function (response) {
                        var obj = JSON.parse(response);
                        $("#deleteMessageBox").modal("hide");
//                         for (var i=0; i<obj.length; i++) {
// //                            alert(response[i]);
// //                            $('#tr_' + obj[i]).fadeOut(300, 0, function () {
// //                                $(this).remove();
// //                            });
//                         }
                        toastr.success('Selected User(s) has been successfully deleted.', '', positionsClass);
                        setInterval(pageReload, 2000); 


                    }
                });
            });
        });

    </script>
@endsection
