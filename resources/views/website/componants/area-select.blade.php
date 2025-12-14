<select class="tf-select w-100 get-shipping-fees" id="area" name="area_id" >
    <option value="">@lang('home.area')</option>
    @foreach ($areas as $area)
        <option @selected(old('area_id') == $area->id ) value="{{$area->id}}">{{$area->name}}</option>
    @endforeach
</select>