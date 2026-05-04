<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use OpenApi\Attributes as OA;


class TicketController extends Controller
{
    #[OA\Get(
        path: "/api/tickets",
        tags: ["Tickets"],
        summary: "Obtener todos los tickets"
    )]
    #[OA\Response(response: 200, description: "Operación exitosa")]
    public function index()
    {
        // Obtener todos los tickets de la base de datos
        return response()->json(Ticket::all());
    }

    #[OA\Post(
        path: "/api/tickets",
        tags: ["Tickets"],
        summary: "Crear un nuevo ticket"
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["title", "initial_message", "author"],
            properties: [
                new OA\Property(property: "title", type: "string"),
                new OA\Property(property: "initial_message", type: "string"),
                new OA\Property(property: "author", type: "string")
            ]
        )
    )]
    #[OA\Response(response: 201, description: "Ticket creado exitosamente")]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'initial_message' => 'required|string',
            'author' => 'required|string|max:255',
        ]);

        $ticket = DB::transaction(function () use ($validated) {
            $ticket = Ticket::create([
                'title' => $validated['title'],
                'initial_message' => $validated['initial_message'],
                'status' => 'open',
            ]);

            $ticket->messages()->create([
                'content' => $validated['initial_message'],
                'author' => $validated['author'],
                'author_type' => 'customer',
            ]);

            return $ticket;
        });

        return response()->json($ticket, 201);
    }
    #[OA\Get(
        path: "/api/tickets/{ticket}",
        tags: ["Tickets"],
        summary: "Mostrar un ticket específico"
    )]
    #[OA\Parameter(
        name: "ticket",
        in: "path",
        required: true,
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\Response(response: 200, description: "Operación exitosa")]
    public function show(Ticket $ticket)
    {
        //Mostrar el ticket con sus mensajes
        return response()->json($ticket->load('messages'));
    }

    #[OA\Put(
        path: "/api/tickets/{ticket}",
        tags: ["Tickets"],
        summary: "Actualizar un ticket"
    )]
    #[OA\Parameter(
        name: "ticket",
        in: "path",
        required: true,
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "title", type: "string")
            ]
        )
    )]
    #[OA\Response(response: 200, description: "Ticket actualizado exitosamente")]
    public function update(Request $request, Ticket $ticket)
    {
        // Validar que al menos el título sea enviado si se quiere actualizar
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
        ]);

        $ticket->update($validated);

        return response()->json($ticket);
    }

    #[OA\Delete(
        path: "/api/tickets/{ticket}",
        tags: ["Tickets"],
        summary: "Eliminar un ticket"
    )]
    #[OA\Parameter(
        name: "ticket",
        in: "path",
        required: true,
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\Response(response: 200, description: "Ticket eliminado con éxito")]
    public function destroy(Ticket $ticket)
    {
        // Borrar el ticket y sus mensajes en cascada
        $ticket->delete();

        return response()->json(['message' => 'Ticket eliminado con éxito'], 200);
    }

    #[OA\Patch(
        path: "/api/tickets/{ticket}/status",
        tags: ["Tickets"],
        summary: "Actualizar estado de un ticket"
    )]
    #[OA\Parameter(
        name: "ticket",
        in: "path",
        required: true,
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["status"],
            properties: [
                new OA\Property(property: "status", type: "string", enum: ["open", "operator_reply", "customer_reply", "closed"])
            ]
        )
    )]
    #[OA\Response(response: 200, description: "Estado actualizado con éxito")]
    public function updateStatus(Request $request, Ticket $ticket)
    {
        // Validar que el estado enviado sea uno de los permitidos
        $validated = $request->validate([
            'status' => 'required|in:open,operator_reply,customer_reply,closed',
        ]);

        $ticket->update(['status' => $validated['status']]);

        return response()->json([
            'message' => 'Estado actualizado con éxito',
            'ticket' => $ticket
        ]);
    }
}
