import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::show
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
export const show = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/survei/{token}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::show
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
show.url = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    token: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        token: args.token,
                }

    return show.definition.url
            .replace('{token}', parsedArgs.token.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::show
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
show.get = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::show
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
show.head = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::show
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
    const showForm = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::show
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
        showForm.get = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::show
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
        showForm.head = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    show.form = showForm
/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::lookup
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:57
 * @route '/survei/{token}/profil'
 */
export const lookup = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(args, options),
    method: 'post',
})

lookup.definition = {
    methods: ["post"],
    url: '/survei/{token}/profil',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::lookup
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:57
 * @route '/survei/{token}/profil'
 */
lookup.url = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    token: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        token: args.token,
                }

    return lookup.definition.url
            .replace('{token}', parsedArgs.token.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::lookup
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:57
 * @route '/survei/{token}/profil'
 */
lookup.post = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: lookup.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::lookup
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:57
 * @route '/survei/{token}/profil'
 */
    const lookupForm = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: lookup.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::lookup
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:57
 * @route '/survei/{token}/profil'
 */
        lookupForm.post = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: lookup.url(args, options),
            method: 'post',
        })
    
    lookup.form = lookupForm
/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::store
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
export const store = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/survei/{token}/kirim',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::store
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
store.url = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    token: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        token: args.token,
                }

    return store.definition.url
            .replace('{token}', parsedArgs.token.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::store
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
store.post = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::store
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
    const storeForm = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::store
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
        storeForm.post = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
const PublicSurveyController = { show, lookup, store }

export default PublicSurveyController