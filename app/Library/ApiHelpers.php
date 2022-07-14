<?php
namespace App\Library;

use Illuminate\Http\JsonResponse;

trait ApiHelpers
{
    protected function isAdmin($user): bool
    {
        if (!empty($user)) {
            return $user->tokenCan('admin');
        }

        return false;
    }

    protected function isWriter($user): bool
    {

        if (!empty($user)) {
            return $user->tokenCan('writer');
        }

        return false;
    }

    protected function isSubscriber($user): bool
    {
        if (!empty($user)) {
            return $user->tokenCan('subscriber');
        }

        return false;
    }

    protected function onSuccess($data, string $message = '', int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => $code,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function onError(int $code, string $message = ''): JsonResponse
    {
        return response()->json([
            'status' => $code,
            'message' => $message,
        ], $code);
    }

    public function sendResponse($result, $message)
    {
    	$response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];

        return response()->json($response, 200);
    }


    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendError($error, $errorMessages = [], $code = 404)
    {
    	$response = [
           // 'success' => false,
           'status_code' => $code,
           //'status'=>200,
            'message' => $error,

        ];

        if(!empty($errorMessages)){
            $response['data'] = $errorMessages;
        }

        return response()->json($response);
    }



    protected function userValidatedRules(): array
    {
        // return [
        //     'name' => ['required', 'string', 'max:255'],
        //     'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
        //     'password' => ['required', 'string', 'min:8', 'confirmed'],
        // ];
        return   [
            'firstname' => 'required|min:3|max:50',
            'lastname' => 'required|min:3|max:50',
            'gender' => 'sometimes|required',
            'company'=>'sometimes|required',
            'mobile'=>'sometimes|required',
            'photo'=>'sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:4096',
            'note' =>'sometimes|required',
            'password' => 'sometimes|min:6|required_with:confirm_password|same:confirm_password',
            'confirm_password' => 'sometimes|min:6'
        ];
    }
}
