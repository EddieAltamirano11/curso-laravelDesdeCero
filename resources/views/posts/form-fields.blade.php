<div>
    <x-input-label for="title" :value="__('Title')"/>
    <x-text-input type="text" id="title" name="title" required value="{{ old('title' ,$post->title) }}" class='w-full mt-1 block' />
    <x-input-error :messages="$errors->get('title')" class="mt-2"/>
</div>

<div>
    <x-input-label for="body" :value="__('Body')"/>
    <x-text-input type="text" id="body" name="body" required value="{{ old('body', $post->body) }}" class='w-full mt-1 block'/>
    <x-input-error :messages="$errors->get('body')" class="mt-2"/>
</div>
