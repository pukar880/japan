<div class="form-group">
    <label class="control-label col-md-2">Roles
        <span class="required"> * </span>
    </label>
    <div class="col-md-2">
        <select class="form-control select2me" name="role_id" id="role_id" required>
            <option value="">--Select Role--</option>
            @foreach($roleList as $role)
                <option value="{!! $role->id !!}"
                        @if(isset($userSel->role_id) && $role->id == $userSel->role_id || $role->id == old('role_id')) selected @endif>{!! $role->title ?? '' !!}</option>
            @endforeach
        </select>
    </div>
</div>



