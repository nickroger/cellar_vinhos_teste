<?php

namespace App\Http\Controllers\Admin;

use App\DTO\Tickets\CreateTicketDTO;
use App\DTO\Tickets\UpdateTicketDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUpdateTicketRequest;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Category;
use App\Services\TicketService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(
        protected TicketService $ticket
    ) {}
    public function index(Request $request)
    {
        $tickets = $this->ticket->getAll(
            data_start: $request->going_date,
            data_end: $request->back_date
        );
        return view('tickets.index', compact('tickets'));
    }
    public function create(User $user, Category $category)
    {
        $users = $this->ticket->getAllUser();
        $categories = $this->ticket->getAllCategories();
        return view('tickets.create', compact('users', 'categories'));
    }

    public function store(StoreUpdateTicketRequest $request)
    {
        $this->ticket->new(CreateTicketDTO::makeFromRequest($request));
        return redirect()
            ->route('tickets.index')
            ->with('message', 'Cadastrado com sucesso!');
    }
    public function show(string $id)
    {
        if (!$this->ticket->findOne($id)) {
            return back();
        }
        $ticket = $this->ticket->findOne($id);
        return view('tickets.show', compact('ticket'));
    }
    public function edit(string $id, User $user)
    {
        if (!$this->ticket->findOne($id)) {
            return back();
        }
        $ticket = $this->ticket->findOne($id);

        $users = $this->ticket->getAllUser();
        $categories = $this->ticket->getAllCategories();
        return view('tickets.edit', compact('ticket', 'users', 'categories'));
    }
    public function update(StoreUpdateTicketRequest $request, Ticket $ticket, string $id)
    {
        $product = $this->ticket->update(UpdateTicketDTO::makeFromRequest($request));
        if (!$product) {
            return back();
        }
        return redirect()
            ->route('tickets.index')
            ->with('message', 'Atualizado com sucesso!');
    }
    public function destroy(string $id)
    {
        $this->ticket->delete($id);
        return redirect()
            ->route('tickets.index')
            ->with('message', 'Deletado com sucesso!');
    }
}
