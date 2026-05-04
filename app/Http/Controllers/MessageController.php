<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\Ticket;
use OpenApi\Attributes as OA;

class MessageController extends Controller
{
    #[OA\Post(
        path: "/api/messages",
        tags: ["Messages"],
        summary: "Agregar un mensaje a un ticket"
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["ticket_id", "content", "author", "author_type"],
            properties: [
                new OA\Property(property: "ticket_id", type: "integer"),
                new OA\Property(property: "content", type: "string"),
                new OA\Property(property: "author", type: "string"),
                new OA\Property(property: "author_type", type: "string", enum: ["customer","operator"])
            ]
        )
    )]
    #[OA\Response(response: 201, description: "Mensaje creado")]
    #[OA\Response(response: 403, description: "Acción denegada")]
    public function store(Request $request)
    {
        // Validar tipos definidos
        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'content' => 'required|string',
            'author' => 'required|string|max:255',
            'author_type' => 'required|in:customer,operator',
        ]);

        $ticket = Ticket::findOrFail($validated['ticket_id']);

        // Inmutabilidad por Cierre
        if ($ticket->status === 'closed') {
            return response()->json(['error' => 'No se pueden agregar mensajes a un ticket cerrado.'], 403);
        }

        // Crear mensaje
        $message = Message::create($validated);

        // Control de Estados Automático
        $newStatus = ($validated['author_type'] === 'operator') ? 'operator_reply' : 'customer_reply';
        $ticket->update(['status' => $newStatus]);

        return response()->json($message, 201);
    }

    #[OA\Put(
        path: "/api/messages/{message}",
        tags: ["Messages"],
        summary: "Actualizar un mensaje"
    )]
    #[OA\Parameter(
        name: "message",
        in: "path",
        required: true,
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["content"],
            properties: [
                new OA\Property(property: "content", type: "string")
            ]
        )
    )]
    #[OA\Response(response: 200, description: "Mensaje actualizado")]
    #[OA\Response(response: 403, description: "Acción denegada")]
    public function update(Request $request, Message $message)
    {
        $ticket = $message->ticket;

        // No se puede editar mensajes si el ticket está cerrado
        if ($ticket->status === 'closed') {
            return response()->json(['error' => 'No se pueden editar mensajes de un ticket cerrado.'], 403);
        }
        // El contenido es obligatorio
        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $message->update($validated);

        return response()->json($message);
    }

    #[OA\Delete(
        path: "/api/messages/{message}",
        tags: ["Messages"],
        summary: "Eliminar un mensaje"
    )]
    #[OA\Parameter(
        name: "message",
        in: "path",
        required: true,
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\Response(response: 200, description: "Mensaje eliminado con éxito")]
    #[OA\Response(response: 403, description: "Acción denegada")]
    public function destroy(Message $message)
    {
        $ticket = $message->ticket;

        // No se pueden borrar mensajes si el ticket está cerrado
        if ($ticket->status === 'closed') {
            return response()->json(['error' => 'No se pueden eliminar mensajes de un ticket cerrado.'], 403);
        }

        // Protección del Mensaje Raíz
        // Buscar el primer mensaje creado para este ticket
        $firstMessage = $ticket->messages()->oldest()->first();

        if ($message->id === $firstMessage->id) {
            return response()->json(['error' => 'El mensaje inicial del ticket no se puede eliminar.'], 403);
        }

        $message->delete();

        return response()->json(['message' => 'Mensaje eliminado con éxito']);
    }
}
