<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;


//UpdateContactRequestはStoreContactRequestをコピーして使うので、StoreContactRequestを継承する
class UpdateContactRequest extends StoreContactRequest{
}
