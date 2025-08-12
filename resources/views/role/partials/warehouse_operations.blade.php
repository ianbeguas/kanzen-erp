<div class="row permission-group">
  <div class="col-md-3">
    <h4 style="margin:0; line-height:28px;">
      Warehouse Operations
    </h4>
  </div>

  <div class="col-md-9">
    <div class="pull-right" style="margin-bottom:8px;">
      <label style="font-weight:normal; margin:0;">
        <input type="checkbox" class="check_all input-icheck">
        {{ __('Select all') }}
      </label>
    </div>

    <div class="clearfix"></div>

    <div class="col-md-12">
      <div class="checkbox">
        <label>
          {!! Form::checkbox(
              'permissions[]',
              'warehouse_operations.access',
              !empty($role_permissions) && in_array('warehouse_operations.access', $role_permissions),
              ['class' => 'input-icheck']
          ) !!}
          {{ __('Access Warehouse Operations') }}
        </label>
      </div>
    </div>
  </div>
</div>
<hr>