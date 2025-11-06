<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = $this->user();
        
        if (! $user) {
            return false;
        }

        $task = $this->route('task');

        // Manager and Admin can comment on any task
        if ($user->isManager() || $user->isAdmin()) {
            return true;
        }

        // User can only comment on assigned tasks
        if ($user->isUser() && $task) {
            return $task->assigned_to === $user->id;
        }

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'body' => 'required|string',
        ];
    }
}
