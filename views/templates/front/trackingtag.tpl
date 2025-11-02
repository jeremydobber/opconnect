<script>
  {literal}
    window.op = window.op||function(...args){(window.op.q=window.op.q||[]).push(args);};
    window.op('init', {
    {/literal}
    clientId: '{$opconnect_client_id}',
    trackScreenViews: {if {$opconnect_track_screen_views} == 1 }true{else}false{/if},
    trackOutgoingLinks: {if {$opconnect_track_outgoing_links} == 1 }true{else}false{/if},
    trackAttributes: {if {$opconnect_track_attributes} == 1 }true{else}false{/if},
    {literal}
    });
  {/literal}
</script>
<script src="{$opconnect_server_url}" defer async></script>
