@extends('backend.template.main_template')
@section('site_title')<title>User Register</title>@endsection
@section('css')
    <link href="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.css')}}"
          rel="stylesheet"
          type="text/css"/>
    <style>
    </style>
@endsection

@section('content')
    @include('backend.flash_message.errors')
    @include('backend.flash_message.flash_message')
    <div class="row">
        <div class="col-md-12">
            <!-- BEGIN VALIDATION STATES-->
            <div class="portlet light portlet-fit portlet-form bordered">
                <div class="portlet-title">
                    <div class="caption font-dark">
                        @if($btn == 'Add')
                            <i class="fa fa-plus-square font-dark"></i>
                        @else
                            <i class="fa fa-edit font-dark"></i>
                        @endif
                        <span class="caption-subject bold uppercase"> {{$title ?? ''}}</span>
                    </div>
                    <div class="tools">
                        <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                    </div>
                    <div class="actions">
                        <a class="btn btn-transparent dark btn-outline btn-circle btn-sm active"
                           href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back </a>
                    </div>
                </div>
                <div class="portlet-body">
                    <!-- BEGIN FORM-->
                    {!! Form::open(['url'=>ADMIN.'/register','class'=>'form-horizontal','id'=>'register','method'=>'post', 'enctype'=>"multipart/form-data"]) !!}
                    <input type="hidden" name="user_id" id="user_id" value="{{$uri_id ?? '' }}">
                    <div class="form-body">
                        <div class="alert alert-danger display-hide">
                            <button class="close" data-close="alert"></button>
                            You have some form errors. Please check below.
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Name
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input type="text" name="name" id="name" data-required="1" class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                       placeholder="Enter Name"
                                       value="{{ $userSel->name ?? old('name') }}" required autofocus/>
                                @if ($errors->has('name'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">E-Mail Address
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input type="text" name="email" id="email" data-required="1" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                                        placeholder="Enter E-Mail Address"
                                       value="{{$userSel->email ?? old('email')}}" required/>
                                @if ($errors->has('email'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('email') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Meta Description
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <textarea name="description"  id="description" rows="10" placeholder="Enter Description" style="width: 100%;" class="form-control{{ $errors->has('description') ? ' is-invalid' : '' }}">{{ $userSel->description ?? old('description') }}</textarea>
                                @if ($errors->has('description'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Facebook Link
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input type="text" name="facebook_link" id="facebook_link" data-required="1" class="form-control{{ $errors->has('facebook_link') ? ' is-invalid' : '' }}"
                                       placeholder="Enter Facebook Link"
                                       value="{{ $userSel->facebook_link ?? old('facebook_link') }}" required autofocus/>
                                @if ($errors->has('facebook_link'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('facebook_link') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Twitter Link
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input type="text" name="twitter_link" id="twitter_link" data-required="1" class="form-control{{ $errors->has('twitter_link') ? ' is-invalid' : '' }}"
                                       placeholder="Enter Twitter Link"
                                       value="{{ $userSel->twitter_link ?? old('twitter_link') }}" required autofocus/>
                                @if ($errors->has('twitter_link'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('twitter_link') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Roles
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-2">
                                <select class="form-control select2me" name="role_id" id="role_id">
                                    <option value="">--Select Role--</option>
                                    @foreach($roleList as $role)
                                        <option value="{!! $role->id !!}"
                                                @if(isset($userSel->role_id) && $role->id == $userSel->role_id) selected @endif>{!! $role->title ?? '' !!}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>


                            <div class="form-group">
                                <label class="control-label col-md-2">Status
                                    <span class="required"> * </span>
                                </label>
                                <div class="col-md-2">
                                    <select class="form-control select2me" name="status">
                                        <option value="">Select Status</option>
                                        <option value="1" @if(isset($userSel->status) && $userSel->status==1) selected @endif>Active</option>
                                        <option value="0" @if(isset($userSel->status) && $userSel->status==0) selected @endif>Inactive</option>
                                    </select>
                                </div>
                            </div>

                        <div class="form-group">
                            <label class="control-label col-md-2">Password
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Confirm Password
                                <span class="required"> * </span>
                            </label>
                            <div class="col-md-10">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                                @if ($errors->has('password'))
                                    <span class="invalid-feedback">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                            <div class="form-actions">
                                <div class="row">
                                    <div class="col-md-offset-3 col-md-9">
                                        <button type="submit" class="btn green">{{ $btn }}</button>
                                        <a class="btn default" href="{{ URL::previous() }}">Cancel</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}
                                <!-- END FORM-->
                        <!-- END VALIDATION STATES-->
                    </div>
                </div>
            </div>
    </div>
    @endsection

    @section('script')
            <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js')}}"
            type="text/javascript"></script>

    <script src="{{url(RESOURCES_BACK_ASSETS.'/pages/scripts/components-date-time-pickers.min.js')}}"
            type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->

    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/jquery-validation/js/jquery.validate.min.js')}}"
            type="text/javascript"></script>
    <script src="{{url('resources/views/backend/users/validation.js')}}" type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <script src="{{url(RESOURCES_BACK_ASSETS.'/global/plugins/bootstrap-fileinput/bootstrap-fileinput.js')}}"
            type="text/javascript"></script>

@endsection
