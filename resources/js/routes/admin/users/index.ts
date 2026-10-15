import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\Access\UserAccessController::index
 * @see app/Http/Controllers/Access/UserAccessController.php:25
 * @route '/admin/pengguna'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/admin/pengguna',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\UserAccessController::index
 * @see app/Http/Controllers/Access/UserAccessController.php:25
 * @route '/admin/pengguna'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\UserAccessController::index
 * @see app/Http/Controllers/Access/UserAccessController.php:25
 * @route '/admin/pengguna'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\UserAccessController::index
 * @see app/Http/Controllers/Access/UserAccessController.php:25
 * @route '/admin/pengguna'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\UserAccessController::index
 * @see app/Http/Controllers/Access/UserAccessController.php:25
 * @route '/admin/pengguna'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\UserAccessController::index
 * @see app/Http/Controllers/Access/UserAccessController.php:25
 * @route '/admin/pengguna'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\UserAccessController::index
 * @see app/Http/Controllers/Access/UserAccessController.php:25
 * @route '/admin/pengguna'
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
* @see \App\Http\Controllers\Access\UserAccessController::store
 * @see app/Http/Controllers/Access/UserAccessController.php:68
 * @route '/admin/pengguna'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/admin/pengguna',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\UserAccessController::store
 * @see app/Http/Controllers/Access/UserAccessController.php:68
 * @route '/admin/pengguna'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\UserAccessController::store
 * @see app/Http/Controllers/Access/UserAccessController.php:68
 * @route '/admin/pengguna'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\UserAccessController::store
 * @see app/Http/Controllers/Access/UserAccessController.php:68
 * @route '/admin/pengguna'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\UserAccessController::store
 * @see app/Http/Controllers/Access/UserAccessController.php:68
 * @route '/admin/pengguna'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\Access\UserAccessController::disable
 * @see app/Http/Controllers/Access/UserAccessController.php:228
 * @route '/admin/pengguna/nonaktifkan'
 */
export const disable = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: disable.url(options),
    method: 'post',
})

disable.definition = {
    methods: ["post"],
    url: '/admin/pengguna/nonaktifkan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\UserAccessController::disable
 * @see app/Http/Controllers/Access/UserAccessController.php:228
 * @route '/admin/pengguna/nonaktifkan'
 */
disable.url = (options?: RouteQueryOptions) => {
    return disable.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\UserAccessController::disable
 * @see app/Http/Controllers/Access/UserAccessController.php:228
 * @route '/admin/pengguna/nonaktifkan'
 */
disable.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: disable.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\UserAccessController::disable
 * @see app/Http/Controllers/Access/UserAccessController.php:228
 * @route '/admin/pengguna/nonaktifkan'
 */
    const disableForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: disable.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\UserAccessController::disable
 * @see app/Http/Controllers/Access/UserAccessController.php:228
 * @route '/admin/pengguna/nonaktifkan'
 */
        disableForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: disable.url(options),
            method: 'post',
        })
    
    disable.form = disableForm
/**
* @see \App\Http\Controllers\Access\UserAccessController::show
 * @see app/Http/Controllers/Access/UserAccessController.php:155
 * @route '/admin/pengguna/{user}'
 */
export const show = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})

show.definition = {
    methods: ["get","head"],
    url: '/admin/pengguna/{user}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Access\UserAccessController::show
 * @see app/Http/Controllers/Access/UserAccessController.php:155
 * @route '/admin/pengguna/{user}'
 */
show.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return show.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\UserAccessController::show
 * @see app/Http/Controllers/Access/UserAccessController.php:155
 * @route '/admin/pengguna/{user}'
 */
show.get = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: show.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Access\UserAccessController::show
 * @see app/Http/Controllers/Access/UserAccessController.php:155
 * @route '/admin/pengguna/{user}'
 */
show.head = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: show.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Access\UserAccessController::show
 * @see app/Http/Controllers/Access/UserAccessController.php:155
 * @route '/admin/pengguna/{user}'
 */
    const showForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: show.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Access\UserAccessController::show
 * @see app/Http/Controllers/Access/UserAccessController.php:155
 * @route '/admin/pengguna/{user}'
 */
        showForm.get = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: show.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Access\UserAccessController::show
 * @see app/Http/Controllers/Access/UserAccessController.php:155
 * @route '/admin/pengguna/{user}'
 */
        showForm.head = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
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
* @see \App\Http\Controllers\Access\UserAccessController::update
 * @see app/Http/Controllers/Access/UserAccessController.php:100
 * @route '/admin/pengguna/{user}'
 */
export const update = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

update.definition = {
    methods: ["post"],
    url: '/admin/pengguna/{user}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\UserAccessController::update
 * @see app/Http/Controllers/Access/UserAccessController.php:100
 * @route '/admin/pengguna/{user}'
 */
update.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return update.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\UserAccessController::update
 * @see app/Http/Controllers/Access/UserAccessController.php:100
 * @route '/admin/pengguna/{user}'
 */
update.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: update.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\UserAccessController::update
 * @see app/Http/Controllers/Access/UserAccessController.php:100
 * @route '/admin/pengguna/{user}'
 */
    const updateForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\UserAccessController::update
 * @see app/Http/Controllers/Access/UserAccessController.php:100
 * @route '/admin/pengguna/{user}'
 */
        updateForm.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, options),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\Access\UserAccessController::password
 * @see app/Http/Controllers/Access/UserAccessController.php:122
 * @route '/admin/pengguna/{user}/sandi'
 */
export const password = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: password.url(args, options),
    method: 'post',
})

password.definition = {
    methods: ["post"],
    url: '/admin/pengguna/{user}/sandi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\UserAccessController::password
 * @see app/Http/Controllers/Access/UserAccessController.php:122
 * @route '/admin/pengguna/{user}/sandi'
 */
password.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return password.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\UserAccessController::password
 * @see app/Http/Controllers/Access/UserAccessController.php:122
 * @route '/admin/pengguna/{user}/sandi'
 */
password.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: password.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\UserAccessController::password
 * @see app/Http/Controllers/Access/UserAccessController.php:122
 * @route '/admin/pengguna/{user}/sandi'
 */
    const passwordForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: password.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\UserAccessController::password
 * @see app/Http/Controllers/Access/UserAccessController.php:122
 * @route '/admin/pengguna/{user}/sandi'
 */
        passwordForm.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: password.url(args, options),
            method: 'post',
        })
    
    password.form = passwordForm
/**
* @see \App\Http\Controllers\Access\UserAccessController::status
 * @see app/Http/Controllers/Access/UserAccessController.php:138
 * @route '/admin/pengguna/{user}/status'
 */
export const status = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(args, options),
    method: 'post',
})

status.definition = {
    methods: ["post"],
    url: '/admin/pengguna/{user}/status',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Access\UserAccessController::status
 * @see app/Http/Controllers/Access/UserAccessController.php:138
 * @route '/admin/pengguna/{user}/status'
 */
status.url = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { user: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { user: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    user: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        user: typeof args.user === 'object'
                ? args.user.id
                : args.user,
                }

    return status.definition.url
            .replace('{user}', parsedArgs.user.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Access\UserAccessController::status
 * @see app/Http/Controllers/Access/UserAccessController.php:138
 * @route '/admin/pengguna/{user}/status'
 */
status.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: status.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Access\UserAccessController::status
 * @see app/Http/Controllers/Access/UserAccessController.php:138
 * @route '/admin/pengguna/{user}/status'
 */
    const statusForm = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: status.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Access\UserAccessController::status
 * @see app/Http/Controllers/Access/UserAccessController.php:138
 * @route '/admin/pengguna/{user}/status'
 */
        statusForm.post = (args: { user: number | { id: number } } | [user: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: status.url(args, options),
            method: 'post',
        })
    
    status.form = statusForm
const users = {
    index: Object.assign(index, index),
store: Object.assign(store, store),
disable: Object.assign(disable, disable),
show: Object.assign(show, show),
update: Object.assign(update, update),
password: Object.assign(password, password),
status: Object.assign(status, status),
}

export default users