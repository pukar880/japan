@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
        <!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.css')}}" rel="stylesheet" type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.css')}}" rel="stylesheet"
      type="text/css"/>
<link href="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/css/bootstrap-lightbox.min.css')}}" rel="stylesheet" type="text/css"/>
@include('backend.language.datatable_custom_style')
<!-- END PAGE LEVEL PLUGINS -->
@endsection

@section('left-button')
    <div class="table-toolbar">
        <div class="row">
            <div class="col-md-6">
                <div class="btn-group">
                    <a href="{{ url(ADMIN.'/language/add') }}" class="btn green btn-sm btn-outline sbold">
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
    <div class="row language_list_all">
        <div class="col-md-12">
            <!-- BEGIN EXAMPLE TABLE PORTLET-->
            <div class="portlet light bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        <i class="icon-list font-dark"></i>
                        <span class="caption-subject bold uppercase"> {{$title ?? '' }}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                    <div class="actions pull-right">
                        <a href="javascript:void(0)" onclick="deleteRows()" class="btn btn-default btn-sm btn-circle delete_option" style="display: none;"><i class="fa fa-trash"></i> Delete</a>
                    </div>
                </div>
                {!! Form::open(['class'=>'form-horizontal','id'=>'language_list','method'=>'post']) !!}
                <div class="portlet-body">
                    <table class="table table-striped table-bordered table-hover table-checkable order-column" id="data-table">
                        <thead>
                        <tr>
                            <th style="display: none;"> Display Order</th>
                            <th class="table-checkbox" style="width: 1px;">
                                <input type="checkbox" class="group-checkable" data-set="#data-table .checkboxes"/>
                            </th>
                            <th> Flag</th>
                            <th> Title</th>
                            <th> Slug</th>
                            <th> Status</th>
                            <th> Default Status</th>
                            <th style="width: 90px;"> Shorting <input type="submit" name="btn_submit" value="Save" class="btn btn-transparent dark btn-outline btn-circle btn-sm active"></th>
                            <th style="width: 45px;"> Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @if(isset($language) && !empty($language))
                            @foreach($language as $val)
                                <tr id="tr_{{ $val->id }}">
                                    <td style="display: none;"> {{$val->display_order  }} </td>
                                    <td><input type="checkbox" name="row_sel[]" class="checkboxes row_sel" value="{{ $val->id }}" id="row_sel_{{ $val->id }}"/></td>
                                    <td>
                                        <div class="fileinput-new thumbnail"
                                             style="width: 50px; height: 40px; text-align: center;">
                                            <?php
                                            $myfile = (isset($val->image)) ? $val->image : '';
                                            ?>
                                            @if (File::exists($myfile))
                                                <?php
                                                $data = getimagesize($myfile);
                                                ?>
                                                {{--<span class="img_size">Image Size : {{$data[0] }} x {{$data[1] }}</span>--}}
                                                <a data-toggle="lightbox" href="#demoLightbox_{{$val->id}}"><img
                                                            src="{!! url($myfile) !!}" alt="{{$val->title ?? '' }}"
                                                            title="{{$val->title ?? '' }}" class="img-responsive"
                                                            style="width: 50px; height: 30px;"/></a>
                                                <div id="demoLightbox_{{$val->id}}" class="lightbox fade" tabindex="-1"
                                                     role="dialog" aria-hidden="true">
                                                    <div class="lightbox-dialog">
                                                        <div class="lightbox-content">
                                                            <img src="{!! url($myfile) !!}">
                                                            <div class="lightbox-caption">
                                                                {{$val->title ?? '' }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @else
                                                <img src="{{ url(DEFAULT_IMAGE)}}" class="img-responsive" alt=""/>
                                            @endif

                                        </div>
                                    </td>
                                    <td> {{$val->title ?? '' }} </td>
                                    <td> {{$val->slug ?? '' }} </td>
                                    <td><span id="status_place_{{$val->id}}">
                                            @if(isset($val->status) && $val->status==1)
                                                @if(isset($val->default_status) && $val->default_status==0)
                                            <a class="stat font-green" href="#confirmStatus" data-status="0"
                                               data-ids="{{ $val->id }}"
                                               data-user="{{ $val->title ?? '' }}" data-rel="status"
                                               data-toggle="modal"
                                               data-title="Status"
                                               data-message='Are you sure you want to change status for this Language ?'><span class="label label-sm label-success">Publish</span></a>
                                                @else
                                                <a class="stat font-green" href="javascript:void(0);"><span class="label label-sm label-success">Publish</span></a>
                                                @endif
                                        @else
                                            <a class="stat font-red-thunderbird" href="#confirmStatus"
                                               data-status="1"
                                               data-ids="{{ $val->id }}"
                                               data-user="{{ $val->title ?? '' }}" data-rel="status"
                                               data-toggle="modal"
                                               data-title="Status"
                                               data-message='Are you sure you want to change status for this Language ?'><span class="label label-sm label-danger">Unpublish</span></a>
                                        @endif
                                        </span></td>
                                    <td><span id="default_status_place_{{$val->id}}">
                                            @if(isset($val->default_status) && $val->default_status==1)
                                                <a class="stat font-green" href="javascript:void(0);"><span class="label label-sm label-success">Default</span></a>
                                            @else
                                                <a class="stat font-red-thunderbird" href="#confirmDefault_status"
                                                   data-default_status="1"
                                                   data-ids="{{ $val->id }}"
                                                   data-user="{{ $val->title ?? ''  }}" data-rel="default_status"
                                                   data-toggle="modal"
                                                   data-title="Default Status"
                                                   data-message='Are you sure you want to change default status for this Language ?'><span class="label label-sm label-danger">Not Default</span></a>
                                            @endif
                                        </span></td>
                                    <td><input type="number" name="display_order[{{ $val->id }}]" id="display_order_{{ $val->id }}" class="form-control display_order_size" value="{{ $val->display_order ?? '' }}"></td>
                                    <td>
                                        <div class="btn-group pull-right">
                                            <button class="btn green  btn-outline dropdown-toggle"
                                                    data-toggle="dropdown">
                                                Actions
                                                <i class="fa fa-angle-down"></i>
                                            </button>
                                            <ul class="dropdown-menu pull-right">

                                                <li>
                                                    <a href="{{ url(ADMIN.'/language/edit/'.$val->id) }}">
                                                        <i class="fa fa-edit"></i> Edit </a>
                                                </li>
                                                <li><a href="#confirmDelete" data-ids="{{ $val->id }}"
                                                       data-user="{{ $val->title ?? '' }}" data-rel="delete"
                                                       data-toggle="modal"
                                                       data-title="Delete {{$val->title ?? '' }}"
                                                       data-message='Are you sure you want to delete this row ?'>
                                                        <i class="fa fa-trash"></i> Delete </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif

                        </tbody>

                    </table>
                    @include('backend.language.record_info_display')
                    @include('backend.language.pagination')
                </div>
                {!! Form::close() !!}
            </div>
            <!-- END EXAMPLE TABLE PORTLET-->
        </div>
    </div>
    @include('backend.language.warning_modal')
    @include('backend.language.ajax_confirm_delete_checkbox_modal')

    @include('backend.language.ajax_confirm_delete_modal')
    @include('backend.language.ajax_confirm_status_change_modal')
    @include('backend.language.ajax_confirm_default_status_change_modal')

    @endsection

    @section('script')
            <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/scripts/datatable.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/datatables.min.js')}}" type="text/javascript"></script>
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/datatables/plugins/bootstrap/datatables.bootstrap.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/table-datatables-fixedheader.min.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    <script src="{{url('resources/views/backend/language/ajax.js')}}" type="text/javascript"></script>
{{--    <script src="{{url('resources/views/backend/language/table-datatables-managed.min.js')}}" type="text/javascript"></script>--}}
    @include('backend.language.table-datatables-managed-min-js')
    <script src="{{url(RESOURCES_BACK_ASSETS.'/layouts/layout/scripts/bootstrap-lightbox.min.js')}}" type="text/javascript"></script>
    <script>
        $("#btnRefresh").click(function() {
//            $('#data-table').DataTable().ajax.reload();
//            $(".portlet-body").load(location.href + " .portlet-body", "");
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
                    html += '</select><span class="selectedItemsNumber btn btn-transparent dark btn-outline btn-sm active" style="display: none;"></span>';
            $('.dataTables_length').replaceWith(html);
        });
        function optioncheck(val) {
            location.href = js_base_url + "/language/list?limit=" + val;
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

        var selected_row = [];
        function deleteRows() {
            selected_row = [];
//    alert($('.row_sel:checked').length);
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
                    url: js_base_url + "/language/delete_selected",
                    headers: {
                        'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {'selected_row': selected_row},

                    success: function (response) {
                        var obj = JSON.parse(response);
                        $("#deleteMessageBox").modal("hide");
                        for (var i=0; i<obj.length; i++) {
//                            alert(response[i]);
                            $('#tr_' + obj[i]).fadeOut(300, 0, function () {
                                $(this).remove();
                            });
                        }
                        toastr.success('Selected Language has been successfully deleted.', '', positionsClass);
                    }
                });
            });
        });


    </script>
@endsection
