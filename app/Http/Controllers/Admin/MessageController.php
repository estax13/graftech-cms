<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        $message->update(['is_read' => true]);
        return view('admin.messages.show', compact('message'));
    }

    public function update(Request $request, Message $message)
    {
        $message->update(['is_read' => $request->has('is_read')]);
        return redirect()->back()->with('success', 'Status da mensagem atualizado.');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Mensagem removida.');
    }

    public function exportCsv()
    {
        $messages = Message::all();

        $response = new StreamedResponse(function() use ($messages) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Nome', 'Telefone', 'Serviço/Assunto', 'Mensagem', 'Data']);

            foreach ($messages as $msg) {
                $extra = json_decode($msg->dynamic_fields, true) ?? [];
                fputcsv($handle, [
                    $msg->id,
                    $msg->name,
                    $msg->phone,
                    $extra['service_interest'] ?? $msg->subject,
                    $msg->message,
                    $msg->created_at->format('d/m/Y H:i')
                ]);
            }
            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="mensagens.csv"');

        return $response;
    }
}
