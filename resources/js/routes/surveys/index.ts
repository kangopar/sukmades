import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../wayfinder'
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/survei'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/survei',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/survei'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/survei'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/survei'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/survei'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/survei'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/survei'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
 * @see routes/public.php:43
 * @route '/survei/{fixture}'
 */
export const show = (args: { fixture: string | number } | [fixture: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/survei/{fixture}',
} satisfies RouteDefinition<["get","head"]>

/**
 * @see routes/public.php:43
 * @route '/survei/{fixture}'
 */
show.url = (args: { fixture: string | number } | [fixture: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { fixture: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    fixture: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        fixture: args.fixture,
                }

    return show.definition.url
            .replace('{fixture}', parsedArgs.fixture.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
 * @see routes/public.php:43
 * @route '/survei/{fixture}'
 */
show.get = (args: { fixture: string | number } | [fixture: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
 * @see routes/public.php:43
 * @route '/survei/{fixture}'
 */
show.head = (args: { fixture: string | number } | [fixture: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
 * @see routes/public.php:43
 * @route '/survei/{fixture}'
 */
    const showForm = (args: { fixture: string | number } | [fixture: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
 * @see routes/public.php:43
 * @route '/survei/{fixture}'
 */
        showForm.get = (args: { fixture: string | number } | [fixture: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
 * @see routes/public.php:43
 * @route '/survei/{fixture}'
 */
        showForm.head = (args: { fixture: string | number } | [fixture: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Survey\PublicSurveyController::live
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
export const live = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: live.url(args, options),
    method: 'get',
})

live.definition = {
    methods: ["get","head"],
    url: '/survei/{token}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::live
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
live.url = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return live.definition.url
            .replace('{token}', parsedArgs.token.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::live
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
live.get = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: live.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::live
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
live.head = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: live.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::live
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
    const liveForm = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: live.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::live
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
        liveForm.get = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: live.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::live
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:22
 * @route '/survei/{token}'
 */
        liveForm.head = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: live.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    live.form = liveForm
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
* @see \App\Http\Controllers\Survey\PublicSurveyController::submit
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
export const submit = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(args, options),
    method: 'post',
})

submit.definition = {
    methods: ["post"],
    url: '/survei/{token}/kirim',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::submit
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
submit.url = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions) => {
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

    return submit.definition.url
            .replace('{token}', parsedArgs.token.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Survey\PublicSurveyController::submit
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
submit.post = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: submit.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::submit
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
    const submitForm = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: submit.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Survey\PublicSurveyController::submit
 * @see app/Http/Controllers/Survey/PublicSurveyController.php:65
 * @route '/survei/{token}/kirim'
 */
        submitForm.post = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: submit.url(args, options),
            method: 'post',
        })
    
    submit.form = submitForm
const surveys = {
    index: Object.assign(index, index),
show: Object.assign(show, show),
live: Object.assign(live, live),
lookup: Object.assign(lookup, lookup),
submit: Object.assign(submit, submit),
}

export default surveys