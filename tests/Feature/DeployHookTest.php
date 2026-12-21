<?php

it('hides the deploy hook when no token is configured', function () {
    config(['app.deploy_hook_token' => null]);

    $this->post('/_deploy/hook', [], ['X-Deploy-Token' => ''])->assertNotFound();
});

it('rejects a wrong deploy token', function () {
    config(['app.deploy_hook_token' => 'secret-token']);

    $this->post('/_deploy/hook', [], ['X-Deploy-Token' => 'nope'])->assertNotFound();
    $this->post('/_deploy/hook')->assertNotFound();
});

it('only accepts POST on the deploy hook', function () {
    config(['app.deploy_hook_token' => 'secret-token']);

    $this->get('/_deploy/hook')->assertStatus(405);
});
