<hr>
<div class="form-group">
    <label class="control-label col-md-2">Image
        <span class="required"> * </span>
    </label>
    <div class="col-md-10">
        <div class="fileinput fileinput-new" data-provides="fileinput">
            <div class="fileinput-new thumbnail" style="width: 200px; height: 150px;">
                <?php $myfile = (isset($userSel->image)) ? $userSel->image : ''?>

                @if (File::exists($myfile))
                    <img src="{!! url($myfile) !!}"
                            alt=""/>
                    <input type="hidden" name="image"
                            value="{{ $myfile ?? 'default' }}">

                @else
                    <img src="{{ url(DEFAULT_IMAGE)}}"
                            alt=""/>
                @endif
            </div>
            <div class="fileinput-preview fileinput-exists thumbnail"
                    style="max-width: 324px; max-height: 150px;"></div>
            <div>
                    <span class="btn default btn-file" style="width: 200px;">
                    <span class="fileinput-new"> Select image </span>
                    <span class="fileinput-exists"> Change </span>
                    <input type="file" id="img" name="image"
                            data-allowed-file-extensions='["png", "jpg"]'/> </span>
                <a href="javascript:;" class="btn red fileinput-exists"
                    data-dismiss="fileinput"> Remove </a>
            </div>
            <div style="max-width: 500px; padding-top: 10px;"> Note : <span class="approprate_size">The image must be a file of type: jpeg, png, jpg.</span></div>
            {{-- <div style="max-width: 500px; padding-top: 10px;"> Approprate Size : <span
                        class="approprate_size">W:324px, H:150px </span></div> --}}
        </div>
    </div>
</div>
