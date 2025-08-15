<div class="form-group">
    <label class="control-label col-md-2">Password
        <span class="required"> * </span>
    </label>
    <div class="col-md-10">
        <input type="password" name="password" id="password" data-required="1" class="form-control"
               placeholder="Enter Password"
               value="{{ $userSel->password ?? '' }}" required autofocus/>
    </div>
</div>
<div class="form-group">
    <label class="control-label col-md-2">Re-type Password
        <span class="required"> * </span>
    </label>
    <div class="col-md-10">
        <input type="password" name="retype_password" id="retype_password" data-required="1" class="form-control"
               placeholder="Enter Re-type Password"
               value="{{ $userSel->retype_password ?? '' }}" required autofocus/>
    </div>
</div>
