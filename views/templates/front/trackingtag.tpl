<script>
  {literal}
    window.op = window.op||function(...args){(window.op.q=window.op.q||[]).push(args);};
    window.op('init', {
    {/literal}
    clientId: '{$opconnect_client_id}',
    trackScreenViews: {$opconnect_track_screen_views},
    trackOutgoingLinks: {$opconnect_track_outgoing_links},
    trackAttributes: {$opconnect_track_attributes},
    {literal}
    });
  {/literal}
</script>
<script src="{$opconnect_server_url}" defer async></script>
