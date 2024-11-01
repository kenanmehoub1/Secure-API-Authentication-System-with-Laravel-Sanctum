<?php
namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponseHandlerTrait
{
  protected function successResponse($data,$message='',$status=200):jsonResponse
  {
    return response()->json(
      [
      'data'=> $data,
      'message'=> $message
      ],$status);
  }
  protected function errorResponse($message='',$status=400):jsonResponse
  {
    return response()->json(
      [
      'message'=> $message
      ],$status);
  }
  protected function successMessage($message='',$status=200):jsonResponse
  {
    return response()->json(
      [
      'message'=> $message
      ],$status);
  }
  
}