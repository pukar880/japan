@extends('backend.template.main_template')
@section('site_title')<title>{{ $title ?? config('app.name') }}</title>@endsection
@section('css')
    <link href="{{url('assets/global/plugins/jquery-multi-select/css/multi-select.css')}}" rel="stylesheet"
          type="text/css"/>
    <style>
        .ms-container .ms-list {
            height: auto !important;
            padding: 0;
            width: auto;
        }
        .ms-container .ms-selectable, .ms-container .ms-selection {
            width: 47% !important;
        }
        .push-right {
            padding-left: 6% !important;
        }
        .ms-container {
            width: 60%;
        }

            .col-md-9 {
                width: 100%;
                margin-left: 20%;
            }
    </style>
    @endsection

    @section('content')
    @include('backend.flash_message.flash_message')
            <!-- start row -->
    <div class="row">
        <!-- start col-md-12 -->
        <div class="col-md-12">
            <div class="col-md-12">
                <div class="portlet light form-fit bordered">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-social-dribbble font-green"></i>
                            <span class="caption-subject font-green bold uppercase">Add Permission - {!! $role[0] !!}</span>

                            {{--<a href="#add-permission" data-toggle="modal"><i class="icon-plus"></i>Permission</a>--}}
                        </div>

                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        <form action="" class="form-horizontal form-row-seperated" method="post">

                            {{csrf_field()}}
                            <div class="form-body">
                                <div class="form-group">
                                    <label class="control-label col-md-3"></label>
                                    <div class="col-md-9">
                                        Remaining permission <span class="push-right" style="margin-left: 11%;
">Assigned Permission</span>
                                        <select multiple="multiple" class="multi-select" id="permissions"
                                                name="permissions[]">
                                            {{--@foreach($role_permissions['all_roles'] as $per_id => $slug)--}}
                                                {{--<option value="{!! $per_id !!}"--}}
                                                        {{--@if(in_array($per_id,$role_permissions['permitted_roles'] )) selected @endif>{!! $slug !!}</option>--}}
                                            {{--@endforeach--}}
                                                @foreach($role_permissions['all_roles'] as $val)
                                                    <option value="{!! $val->id !!}"
                                                            @if(in_array($val->id,$role_permissions['permitted_roles'] )) selected @endif>{!! $val->display_name ?? '' !!}</option>
                                                @endforeach



                                        </select>
                                    </div>
                                </div>

                            </div>
                            <div class="form-actions">
                                <div class="row">
                                    <div class="col-md-offset-3 col-md-9">
                                        <button type="submit" class="btn green">
                                            <i class="icon-arrow-right"></i> Create
                                        </button>
                                        <input type="submit" class="btn default" name="cnc" value="Create and Close">
                                        <a class="btn default" href="{{url('user/roles')}}"> Cancel</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- END FORM-->
                    </div>
                </div>
                <!-- END PORTLET-->
            </div>
        </div> <!-- end col-md-12 -->
    </div> <!-- end row -->



    <div class="modal fade" id="add-permission" tabindex="-1" role="basic" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="" method="post" class="form-horizontal form-bordered" id="create_role">

                    {{csrf_field()}}
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
                        <h4 class="modal-title"><i class="icon-plus"></i> Add new Role</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-body">


                            <!-- Role Name Form Inupt -->
                            <div class="form-group">
                                <label for="" class="control-label col-md-2"> Role Name <span class="required">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" name="role_name" class="form-control"
                                           placeholder="Insert role name here"/>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-2">Permission</label>
                                <div class="col-md-9">

                                </div>


                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn dark btn-outline" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn green btn-outline">Save</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>



@endsection

@section('script')
    <script src="{{url('assets/global/plugins/jquery-multi-select/js/jquery.multi-select.js')}}"
            type="text/javascript"></script>

    <script>
        $('#permissions').multiSelect();
    </script>
@endsection
