Cypress.Commands.add('waitForInertia', () => {
    cy.get('#app', { timeout: 10000 }).should('exist');
    cy.get('body', { timeout: 5000 }).should('not.be.empty');
});

Cypress.Commands.add('selectFirstOption', (dataCySelector) => {
    cy.get(`[data-cy="${dataCySelector}"]`)
        .find('[data-cy*="-input"], [name]')
        .first()
        .click({ force: true });

    cy.get(`[data-cy="${dataCySelector}-dropdown"], [role="listbox"]`, { timeout: 5000 })
        .should('be.visible');

    cy.get(`[data-cy="${dataCySelector}-dropdown"] [data-cy-option], .px-4.py-2, [role="option"]`)
        .first()
        .click({ force: true });
});

Cypress.Commands.add('assertApplicationExists', (participantId, olympiadSlug) => {
    cy.task('db:checkApplication', {
        participant_id: participantId,
        olympiad_slug: olympiadSlug
    }).then((exists) => {
        expect(exists, `Заявка участника ${participantId} на олимпиаду ${olympiadSlug} должна существовать`).to.be.true;
    });
});

Cypress.Commands.add('clearParticipantApplications', (email) => {
    cy.task('db:clearApplications', { email }).then(() => { });
});
