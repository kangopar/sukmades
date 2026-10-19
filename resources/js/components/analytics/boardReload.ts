export type BoardCancelToken = { cancel: () => void };

export type BoardReloadOptions = {
    only: string[];
    showProgress?: boolean;
    headers?: Record<string, string>;
    onCancelToken?: (token: BoardCancelToken) => void;
    onHttpException?: (response: { status?: number }) => boolean | void;
    onNetworkError?: () => void;
    onFinish?: () => void;
};

export type BoardRouter = {
    reload: (options: BoardReloadOptions) => void;
};
