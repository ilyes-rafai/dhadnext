@component('mail::message')
# Hello DHADX,

Someone just left a new comment on your blog **DHAD Sync**.

Post: **{{ $comment->post->title_en }}** <br>
Author: **{{ $comment->name ?? 'Anonymous' }}**<br>
Comment: **{{ $comment->body }}**

@component('mail::button', ['url' => config('app.url') . '/admin/comments'])
Go to Admin Panel
@endcomponent

*This comment is currently hidden until you approve it.*

Thanks,<br>
{{ config('app.name') }}
@endcomponent
