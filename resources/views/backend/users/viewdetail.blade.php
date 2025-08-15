<?php
use App\Libraries\Globallibrary;
$globalObj = new Globallibrary();
?>
@extends('backend.template.main_template')
@section('css')
<!-- BEGIN PAGE LEVEL PLUGINS -->
<link href="{{url(RESOURCES_BACK_ASSETS.'/pages/css/profile.min.css') }}" rel="stylesheet" type="text/css" />
<style>
    .flip-scroll table,
    .table td .img-responsive {
        width: inherit;
    }

</style>
@endsection
@section('content')
@include('backend.flash_message.flash_message')
{{-- <div class="note note-info">
        <p> Last Updated By : {{$globalObj->getname($userSel->updated_by)}} ({{$globalObj->getemail($userSel->updated_by)}}) ({{$globalObj->getuserrole($userSel->updated_by)->title}}) </p>
</div> --}}
<div class="row">
    <div class="col-md-12">
        <!-- BEGIN PROFILE CONTENT -->
        <div class="portlet light portlet-fit portlet-form bordered">
            <div class="portlet-title">
                <div class="caption font-dark">
                    <i class="icon-user font-dark"></i>
                    <span class="caption-subject bold uppercase"> {{$title ?? ''}}</span>
                </div>
                <div class="tools">
                    <a href="javascript:;" class="reload" id="btnRefresh" data-original-title="" title=""> </a>
                </div>
                <div class="actions">
                    <a class="btn btn-transparent dark btn-outline btn-circle btn-sm active" href="{{ URL::previous() }}"><i class="icon-action-undo"></i> Back </a>
                </div>
            </div>
            <div class="portlet-body">
                <table class="table table-striped">
                    <?php $myfile = (isset($userSel->image)) ? $userSel->image : ''?>
                    @if (File::exists($myfile))
                    <tr>
                        <td style="width:30%;font-weight: bold;">Profile</td>
                        <td>
                            @if (File::exists($myfile))
                            <img src="{!! url($myfile) !!}" class="img-responsive" style="width: 184px; height: 138px;" />
                            @else
                            <img src="{{ url(COMPANY_DEFAULT_IMAGE)}}" class="img-responsive" alt="" />
                            @endif
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td style="width:30%;font-weight: bold;">Full Name</td>
                        <td>
                            @if(!empty($userSel->name))
                            {{ $userSel->name ?? ''}}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="width:30%;font-weight: bold;">Email</td>
                        <td>
                            @if(!empty($userSel->email))
                            {{ $userSel->email ?? ''}}
                            @endif
                        </td>
                    </tr>
                    @if(!empty($userSel->multiple_email) && $userSel->multiple_email != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Multiple Email by comma seperate</td>
                        <td>
                            @if(!empty($userSel->multiple_email))
                            {{ $userSel->multiple_email ?? ''}}
                            @endif
                        </td>
                    </tr>
                    @endif
                    @if(!empty($userSel->contact_no) && $userSel->contact_no != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Contact</td>
                        <td>
                            @if(!empty($userSel->contact_no))
                            {{ $userSel->contact_no ?? ''}}
                            @endif
                        </td>
                    </tr>
                    @endif
                    @if(!empty($userSel->multiple_contact_no) && $userSel->multiple_contact_no != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Multiple contact no. by comma seperate</td>
                        <td>
                            @if(!empty($userSel->multiple_contact_no))
                            {{ $userSel->multiple_contact_no ?? ''}}
                            @endif
                        </td>
                    </tr>
                    @endif
                    @if(!empty($userSel->address) && $userSel->address != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Address</td>
                        <td>
                            @if(!empty($userSel->address))
                            {{ $userSel->address ?? ''}}
                            @endif
                        </td>
                    </tr>
                    @endif
                    @if(!empty($userSel->website) && $userSel->website != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Website</td>
                        <td>
                            @if(!empty($userSel->website))
                            {{ $userSel->website ?? ''}}
                            @endif
                        </td>
                    </tr>
                    @endif
                    @if(!empty($userSel->partner_res_no) && $userSel->partner_res_no != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Partner Registration No.</td>
                        <td> {{ $userSel->partner_res_no ?? ''}}</td>
                    </tr>
                    @endif

                    @if(!empty($userSel->license_no) && $userSel->license_no != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Chauffeur License No.</td>
                        <td> {{ $userSel->license_no ?? ''}}</td>
                    </tr>
                    @endif

                    @if(!empty($userSel->license_expired_date) && $userSel->license_expired_date != '0000-00-00' && $userSel->license_expired_date != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Chauffeur License Expired Date</td>
                        <td> {{ $globalObj->dateFormat_mjy($userSel->license_expired_date)}}</td>
                    </tr>
                    @endif

                    @if(!empty($userSel->vehicle_registration_no) && $userSel->vehicle_registration_no != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Vehicle Registration No.</td>
                        <td> {{ $userSel->vehicle_registration_no ?? ''}}</td>
                    </tr>
                    @endif

                    <?php /* ?>
                    <tr>
                        <td style="width:30%;font-weight: bold;">Description</td>
                        <td>
                            @if(!empty($userSel->description))
                            {!! $userSel->description ?? '' !!}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="width:30%;font-weight: bold;">Facebook</td>
                        <td>
                            @if(!empty($userSel->facebook_link))
                            {{ $userSel->facebook_link ?? ''}}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="width:30%;font-weight: bold;">Twitter</td>
                        <td>
                            @if(!empty($userSel->twitter_link))
                            {{ $userSel->twitter_link ?? ''}}
                            @endif
                        </td>
                    </tr>
                    <?php */ ?>
                    <tr>
                        <td style="width:30%;font-weight: bold;">Created At</td>
                        <td>
                            @if(!empty($userSel->created_at))
                            {{date("F j, Y, g:i a",  strtotime($userSel->created_at))}}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="width:30%;font-weight: bold;">Created By</td>
                        <td>
                            @if(!empty($userSel->created_by))
                            {{$globalObj->getname($userSel->created_by)}} ({{$globalObj->getemail($userSel->created_by)}}) <strong>[{{$globalObj->getuserrole($userSel->created_by)->title}}]</strong>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="width:30%;font-weight: bold;">Updated At</td>
                        <td>
                            @if(!empty($userSel->updated_at))
                            {{date("F j, Y, g:i a",  strtotime($userSel->updated_at))}}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="width:30%;font-weight: bold;">Updated By</td>
                        <td>
                            @if(!empty($userSel->updated_by))
                            @if($userSel->updated_by == Auth::user()->id)
                            Self
                            @else
                            {{$globalObj->getname($userSel->updated_by)}} ({{$globalObj->getemail($userSel->updated_by)}}) <strong>[{{$globalObj->getuserrole($userSel->updated_by)->title}}]</strong>
                            @endif
                            @endif
                        </td>
                    </tr>
                    @if(Auth::user()->id == $userSel->id)
                    <tr>
                        <td style="width:30%;font-weight: bold;">My Own Role</td>
                        <td>
                            <strong>[{{$globalObj->getuserrole(Auth::user()->id)->title}}]</strong>
                        </td>
                    </tr>
                    @else
                    <tr>
                        <td style="width:30%;font-weight: bold;">Role</td>
                        <td>
                            <strong>[{{$globalObj->getuserrole($userSel->id)->title}}]</strong>
                        </td>
                    </tr>
                    @endif

                    @if($userSel->role_id!=4 && !empty($userSel->status) && $userSel->status != null)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Status</td>
                        <td>
                            @if($userSel->status == 1)
                            Active
                            @else
                            Inactive
                            @endif
                        </td>
                    </tr>
                    @endif

                    @if($userSel->role_id==4)
                    <tr>
                        <td style="width:30%;font-weight: bold;">Status</td>
                        <td>
                            @if($userSel->license_expired_date>=date('Y-m-d'))
                            Active
                            @else
                            Inactive
                            @endif
                        </td>
                    </tr>
                    @endif

                </table>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
<script>
    $("#btnRefresh").click(function() {
        $(".portlet-body").load(location.href + " .portlet-body*", "");
        //            $('#data-table').DataTable().ajax.reload();
        //            location.reload();
    });

</script>
@endsection
