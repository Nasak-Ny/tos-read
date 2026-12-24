@props(['invitation', 'action'])

@php($message = __(':action to join the ":team" team.', ['action' => $action, 'team' => $invitation['teamName']]))

<x-auth-session-status data-test="team-invitation-alert" :status="$message" />
