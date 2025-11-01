<form action="{{ url('/produto/novo') }}" method="POST">
    @csrf
    <div>
        <label for="nome">Nome</label><br>
        <input type="text" id="nome" name="nome" required>
    </div>
    <div>
        <label for="descricao">Descrição</label><br>
        <textarea id="descricao" name="descricao"></textarea>
    </div>
    <div>
        <label for="preco">Preço</label><br>
        <input type="number" id="preco" name="preco" step="0.01" min="0" required>
    </div>
    <div>
        <label for="quantidade">Quantidade</label><br>
        <input type="number" id="quantidade" name="quantidade" min="0" required>
    </div>
    <div>
        <button type="submit">Salvar</button>
    </div>
</form>
