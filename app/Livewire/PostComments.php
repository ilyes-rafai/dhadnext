<?php

namespace App\Livewire;

use App\Mail\NewCommentNotification;
use App\Models\Post;
use Livewire\Component;
use Illuminate\Support\Facades\Mail;

class PostComments extends Component
{
    public Post $post;
    public $name;
    public $body;

    /**
     * تعريف القواعد بشكل ديناميكي لدعم الترجمة
     */
    protected function rules()
    {
        return [
            'name' => 'nullable|string|max:255',
            'body' => 'required|min:5',
        ];
    }

    /**
     * تخصيص رسائل الخطأ لتظهر بلغة المستخدم
     */
    protected function messages()
    {
        return [
            'name.max' => __('post_comments.validation_name_max'),
            'body.required' => __('post_comments.validation_body_required'),
            'body.min' => __('post_comments.validation_body_min', ['min' => 5]),
        ];
    }

    public function postComment()
    {
        $this->validate();

        $comment = $this->post->comments()->create([
            'name' => $this->name ?? "anonymous",
            'body' => $this->body,
            'is_visible' => false, // يحتاج موافقة المشرف
            'is_read' => false,    // لتنبيهك في لوحة التحكم
        ]);

        Mail::to('dhadx25@gmail.com')->queue(new NewCommentNotification($comment));

        $this->reset(['name', 'body']);

        // إرسال رسالة النجاح المترجمة
        session()->flash('message', __('post_comments.success_notification'));
    }

    public function render()
    {
        return view('livewire.post-comments', [
            'comments' => $this->post->comments()
                ->where('is_visible', true)
                ->latest()
                ->get()
        ]);
    }
}
