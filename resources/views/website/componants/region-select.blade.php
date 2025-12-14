<select class="tf-select w-100 get-areas" id="region" name="region_id" >
    <option value="">@lang('home.region')</option>
    @foreach ($regions as $region)
        <option @selected(old('region_id') == $region->id ) value="{{$region->id}}">{{$region->name}}</option>
    @endforeach
</select>