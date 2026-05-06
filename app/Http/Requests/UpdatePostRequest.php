<?php

namespace App\Http\Requests;

use App\Models\Post;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        $post = $this->route('post');
        $postId = $post instanceof Post ? $post->getKey() : $post;

        return [
            'title' => "sometimes|string|max:255|unique:posts,title,{$postId}",
            'content' => 'sometimes|string|min:10',
            'is_published' => 'sometimes|boolean',
            'published_at' => 'sometimes|nullable|date',
        ];
    }
}
