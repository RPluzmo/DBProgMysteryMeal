export async function postJson(url, payload, csrfToken) {
    if (!url) {
        throw new Error('Pieprasijuma marsruts nav pieejams.');
    }

    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(payload),
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        throw new Error(data.message || 'Pieprasijuma kluda.');
    }

    return data;
}
