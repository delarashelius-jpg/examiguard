export class ApiError extends Error {
    constructor(message, status, details) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.details = details;
    }
}

export function createApiClient(baseUrl, fetchImplementation = window.fetch.bind(window)) {
    const request = async (path, { method = 'GET', body, headers = {}, ...options } = {}) => {
        const response = await fetchImplementation(`${baseUrl}${path}`, {
            ...options,
            method,
            headers: {
                Accept: 'application/json',
                ...(body === undefined ? {} : { 'Content-Type': 'application/json' }),
                ...headers,
            },
            ...(body === undefined ? {} : { body: JSON.stringify(body) }),
        });

        let responseBody = null;
        if (response.status !== 204) {
            const contentType = response.headers.get('content-type') || '';
            responseBody = contentType.includes('application/json')
                ? await response.json()
                : await response.text();
        }

        if (!response.ok) {
            const message = responseBody && typeof responseBody === 'object' && typeof responseBody.message === 'string'
                ? responseBody.message
                : `API request failed (${response.status}).`;
            throw new ApiError(message, response.status, responseBody);
        }

        return responseBody;
    };

    return Object.freeze({
        get: (path, options) => request(path, options),
        create: (path, record, options) => request(path, { ...options, method: 'POST', body: record }),
        update: (path, id, record, options) => request(`${path}/${encodeURIComponent(id)}`, { ...options, method: 'PUT', body: record }),
        patch: (path, id, changes, options) => request(`${path}/${encodeURIComponent(id)}`, { ...options, method: 'PATCH', body: changes }),
        remove: (path, id, options) => request(`${path}/${encodeURIComponent(id)}`, { ...options, method: 'DELETE' }),
    });
}
