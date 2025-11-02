<script>
  {literal}
    window.op = window.op||function(...args){(window.op.q=window.op.q||[]).push(args);};
    window.op('init', {
    {/literal}
    clientId: '{$opconnect_client_id}',
    trackScreenViews: true,
    trackOutgoingLinks: true,
    trackAttributes: true,
    {literal}
    });
  {/literal}
</script>
<script src="{$opconnect_server_url}" defer async></script>
