@if (isset($is_edit) && $is_edit===1)

@foreach($CategoryData as $val)
<option value="{{$val->id}}" {{ (collect(old('sub_category_id',$sub_category_id))->contains($val->id))?'selected':'' }}>{{ucfirst($val->name)}}</option>
@endforeach

@else
<option value="" disabled selected>
    All
    Category
</option>
@foreach($CategoryData as $val)

@if(is_array($sub_category_id))
<option value="{{ $val->id }}" {{ in_array($val->id, old('sub_category_id', $sub_category_id ?? [])) ? 'selected' : '' }}>
    {{ ucfirst($val->name) }}
</option>
@else
<option value="{{$val->id}}" {{ (collect(old('sub_category_id',$sub_category_id))->contains($val->id))?'selected':'' }}>{{ucfirst($val->name)}}</option>
@endif
@endforeach

@endif