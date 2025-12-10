<script>
  {literal}
    window.op=window.op||function(){var n=[];return new Proxy(function(){arguments.length&&n.push([].slice.call(arguments))},{get:function(t,r){return"q"===r?n:function(){n.push([r].concat([].slice.call(arguments)))}} ,has:function(t,r){return"q"===r}}) }();
    window.op('init', {
      {/literal}
      clientId: '{$opconnect_client_id}',
      apiUrl: '{$opconnect_server_url}'
      trackScreenViews: {if {$opconnect_track_screen_views} == 1 }true{else}false{/if},
      trackOutgoingLinks: {if {$opconnect_track_outgoing_links} == 1 }true{else}false{/if},
      trackAttributes: {if {$opconnect_track_attributes} == 1 }true{else}false{/if},
      {literal}
    });
  {/literal}
</script>
<script src="https://openpanel.dev/op1.js" defer async></script>
