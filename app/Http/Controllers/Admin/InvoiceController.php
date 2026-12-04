<?php
namespace App\Http\Controllers\Admin;

use App\apiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\{Invoice, Order};
use App\Services\InvoiceService;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    use apiResponse;
    public function __construct(private InvoiceService $service) {}

    public function index(Request $request)
    {
        $invoices = Invoice::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->search, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('number', 'like', "%$s%")
                  ->orWhere('customer_name', 'like', "%$s%");
            }))
            ->latest()
            ->paginate(20);

        return $this->apiResponse(InvoiceResource::collection($invoices)," تمت بنجاح",200) ;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name'      => 'required|string|max:255',
            'customer_email'     => 'nullable|email',
            'customer_phone'     => 'nullable|string|max:20',
            'customer_address'   => 'nullable|string',
            'discount'           => 'nullable|numeric|min:0',
            'tax_rate'           => 'nullable|numeric|between:0,100',
            'shipping'           => 'nullable|numeric|min:0',
            'notes'              => 'nullable|string',
            'items'              => 'required|array|min:1',
            'items.*.product_id' => 'nullable|integer|exists:products,id',
            'items.*.name'       => 'required|string',
            'items.*.quantity'   => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $items = $data['items'];
        unset($data['items']);

        $invoice = $this->service->create($data, $items)->load('items');

        return $this->apiResponse(new InvoiceResource($invoice),"تمت بنجاح",201);
    }

    // فاتورة من أوردر موجود
    public function fromOrder(Order $order)
    {
        if ($order->invoice) {
            return $this->apiResponse(new InvoiceResource($order->invoice->load('items')),"تمت بنجاح",200);
        }

        $invoice = $this->service->createFromOrder($order)->load('items');

        return $this->apiResponse(new InvoiceResource($invoice),"تمت بنجاح",200);
    }

    public function show(string $invoice_numper)
    {
        $invoice=Invoice::where("number",$invoice_numper)->first();
        if(!$invoice){
            return $this->apiResponse(null,"لا يوجد بيانات",404);
        }
        return $this->apiResponse(new InvoiceResource($invoice->load('items')),"تمت بنجاح",200);
    }

    public function updateStatus(Request $request, string $invoice_numper)
    {
        $invoice=Invoice::where("numper",$invoice_numper)->first();
        if(!$invoice){
            return $this->apiResponse(null,"لا يوجد بيانات",404);
        }
        $request->validate(['status' => 'required|in:issued,paid,cancelled']);
        $invoice->update(['status' => $request->status]);

        return $this->apiResponse(new InvoiceResource($invoice->load('items')),"تمت بنجاح",200);
    }

    // عرض PDF في المتصفح
    public function pdf(Invoice $invoice)
    {
        return $this->makePdf($invoice, 'inline');
    }

    // تحميل PDF
    public function download(Invoice $invoice)
    {
        return $this->makePdf($invoice, 'attachment');
    }

    private function makePdf(Invoice $invoice, string $disposition)
    {
        $invoice->load('items');
        $html = view('invoices.pdf', compact('invoice'))->render();

        $mpdf = new \Mpdf\Mpdf([
            'mode'          => 'utf-8',
            'format'        => 'A4',
            'default_font'  => 'dejavusans',
            'tempDir'       => storage_path('app/mpdf'),
            'margin_top'    => 15,
            'margin_bottom' => 15,
        ]);
        $mpdf->SetDirectionality('rtl');
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont   = true;
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => $disposition . '; filename="' . $invoice->number . '.pdf"',
        ]);
    }
}
