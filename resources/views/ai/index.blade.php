<x-layouts.catalog title="Lessen in je AI">
    <article class="ai-page">
        <h1 class="font-display text-4xl sm:text-5xl">Lessen in je AI<span class="text-kdg-violet">.</span></h1>
        <p>Voeg de lessen toe aan je AI-assistent. Die kan er dan in zoeken, je iets uitleggen aan de hand van de slides en naar de juiste slide verwijzen. Je hebt geen account of wachtwoord nodig, en de assistent kan niets wijzigen.</p>

        <h2>Adres van de server</h2>
        <pre><code>{{ route('mcp.slides') }}</code></pre>

        <h2>Claude (web en app)</h2>
        <p>Open de instellingen, ga naar <strong>Connectors</strong>, voeg een eigen connector toe en plak het adres.</p>

        <h2>Claude Code</h2>
        <pre><code>claude mcp add --transport http mct-lessen {{ route('mcp.slides') }}</code></pre>

        <h2>ChatGPT</h2>
        <p>Zet in de instellingen onder <strong>Connectors</strong> de ontwikkelaarsmodus aan, maak een nieuwe connector met het adres en kies geen authenticatie. Of dit kan, hangt af van je abonnement.</p>

        <h2>Andere assistenten</h2>
        <p>Elke client die MCP over HTTP ondersteunt, werkt. Vaak volstaat deze instelling:</p>
        <pre><code>{
  "mcpServers": {
    "mct-lessen": {
      "url": "{{ route('mcp.slides') }}"
    }
  }
}</code></pre>

        <h2>Probeer dan</h2>
        <ul>
            <li>"Zoek in de MCT-lessen naar Git en vat samen wat ik moet kennen."</li>
            <li>"Stel me vijf vragen over de les over afspraken."</li>
        </ul>
    </article>
</x-layouts.catalog>
