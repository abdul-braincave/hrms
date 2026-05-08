<?php

/** --------------------------------------------------------------------------------
 * This classes renders the response for the [create] process for the tasks
 * controller
 * @package    Grow CRM
 * @author     NextLoop
 *----------------------------------------------------------------------------------*/

namespace App\Http\Responses\Saleorder;
use Illuminate\Contracts\Support\Responsable;
use App\Models\Xin_company;
use App\Models\Quos;
use Illuminate\Support\Facades\DB;

class SaleOrderDetailsResponse implements Responsable
{
    private $data;

    public function __construct($data = [])
    {
        $this->data = (object)$data;
    }

    public function toResponse($request)
    {
        $quotation = $this->data->quotation;
        $customer  = $this->data->customer;
        $products  = $this->data->products;
        $payment_schedules = $this->data->payment_schedules;
        $company = $this->data->company;
        $client = $this->data->client;
        $estimates = $this->data->estimates;
        return response()->json([
            "dom_html" => [
                [
                    "selector" => "#p_id_add_quox",
                    "value" => $quotation->project_s_add ?? ''
                ],
                [
                    "selector" => "#p_id_name_quox",
                    "value" => $quotation->pic_name ?? ''
                ],
                [
                    "selector" => "#p_id_contact_quox",
                    "value" => $quotation->pic_phone ?? ''
                ],
                [
                    "selector" => "#p_id_email_quox",
                    "value" => $quotation->pic_email ?? ''
                ],
                [
                    "selector" => "#quox_title",
                    "value" => $quotation->q_title ?? ''
                ],
                [
                    "selector" => "#saleOrderAmountQuox",
                    "value" => $quotation->quotation_amount ?? ''
                ],
                [
                    "selector" => "#bill_clientid_quox",
                    "value" => $quotation->customer_id ?? ''
                ],
                [
                    "selector" => "#company_id_quox",
                    "value" => $quotation->quotation_for ?? ''
                ],
                [
                    "selector" => "#bill_date_add_edit",
                    "value" => $quotation->q_date ?? ''
                ],
                [
                    "selector" => "#bill_expiry_date_add_edit",
                    "value" => $quotation->q_expire_date ?? ''
                ],
                [
                        "selector" => "#p_id_add_quox",
                        "value" => $quotation->project_s_add ?? ''
                ],
                 [
                        "selector" => "#p_id_name_quox",
                        "value" => $quotation->pic_name ?? ''
                ],
                [
                        "selector" => "#p_id_contact_quox",
                        "value" => $quotation->pic_phone ?? ''
                ],
                [
                        "selector" => "#p_id_email_quox",
                        "value" => $quotation->pic_email ?? ''
                ],
                [
                        "selector" => "#bill_notes",
                        "value" => $quotation->q_notes ?? ''
                ],
                [
                        "selector" => "#bill_notes_Scope",
                        "value" => $quotation->scoop ?? ''
                ],
                [
                        "selector" => "#bill_terms",
                        "value" => $quotation->term_condition ?? ''
                ],
                [
                        "selector" => "#bill_notes_Exclution",
                        "value" => $estimates->	bill_exclution ?? ''
                ]
            ],
            "customer" => [
                "id" => $customer->client_id ?? null,
                  "company_id" => $quotation->quotation_for ?? null,
                "text" => $customer->full_name ?? null,
            ],
                "products" => $products,
                'payment_schedules' => $payment_schedules,
                'company' => $company,
                'client' => $client
        ]);
    }
}
