import { Head, usePage, useForm, router } from '@inertiajs/react';
import { useState } from 'react';

export default function About() {

    const {
        url,
        component,
        flash,
        props: { creator },
    } = usePage();

    const { errors } = usePage().props;

    const [values, setValues] = useState({
        first_name: null,
        last_name: null,
        email: null,
    });

    function handleChange(e) {
        setValues((values) => ({
            ...values,
            [e.target.id]: e.target.value,
        }));
    }

    function handleSubmit(e) {
        e.preventDefault();
        router.post('/users', values);
    }

    const { data, setData, post, progress } = useForm({
        name: null,
        avatar: null,
    });

    function submit(e) {
        e.preventDefault();
        post('/users');
    }

    return (
        <main>
            <Head>
                <title>About นะ</title>
                <meta name="description" content="Your About" />
            </Head>
            About {creator}?{' '}
            {flash.status && <div className="toast">{flash.status}</div>}
            <br />
            {url + '->' + component}
            <br />
            <form onSubmit={submit}>
                <input
                    type="text"
                    value={data.name}
                    onChange={(e) => setData('name', e.target.value)}
                />
                <input
                    type="file"
                    onChange={(e) => setData('avatar', e.target.files[0])}
                />
                {progress && (
                    <progress value={progress.percentage} max="100">
                        {progress.percentage}%
                    </progress>
                )}
                <button type="submit">Submit</button>
            </form>
            ===========================================
            <br />
            <form onSubmit={handleSubmit}>
                <label htmlFor="first_name">First name:</label>
                <input
                    id="first_name"
                    value={values.first_name}
                    onChange={handleChange}
                />
                {errors.first_name &&
                    errors.first_name.map((error, index) => (
                        <p key={index}>{error}</p>
                    ))}
                <label htmlFor="last_name">Last name:</label>
                <input
                    id="last_name"
                    value={values.last_name}
                    onChange={handleChange}
                />
                {errors.last_name &&
                    errors.last_name.map((error, index) => (
                        <p key={index}>{error}</p>
                    ))}
                <label htmlFor="email">Email:</label>
                <input
                    id="email"
                    value={values.email}
                    onChange={handleChange}
                />
                {errors.email &&
                    errors.email.map((error, index) => (
                        <p key={index}>{error}</p>
                    ))}
                <button type="submit">Submit</button>
            </form>
        </main>
    );
}
